<?php

namespace Manager\Controllers;

use Manager\Models\Projects          as Projects,
    Manager\Models\EstimateRequests  as EstimateRequests,
    Manager\Models\ProjectActivities as ProjectActivities;

use Mustache_Engine as Mustache;

use Phalcon\Forms\Form,
    Phalcon\Forms\Element\Text,
    Phalcon\Forms\Element\Textarea,
    Phalcon\Forms\Element\Password,
    Phalcon\Forms\Element\Select,
    Phalcon\Forms\Element\File,
    Phalcon\Forms\Element\Hidden;

class ProjectEstimateRequestsController extends ControllerBase
{
  public function IndexAction()
  {
    $this->permissionHandler("team");
    $unique  = $this->dispatcher->getParam("project","string");
    $project = Projects::findFirstByUnique($unique);

    $requests = EstimateRequests::find([
      "project" => $project->_,
      "order"   => "status ASC , date ASC"
    ]);

    $this->view->requests = $requests;
    $this->view->project = $project;
    $this->view->pick("projects/requests");
  }

  public function NewAction()
  {
    $this->response->setContentType("application/json");

    $uniqueP = $this->dispatcher->getParam("project","string");
    $project = Projects::findFirstByUnique($uniqueP);

    if(!$this->request->isPost()):
      $this->flags['status'] = false ;
      $this->flags['toast']  = "error";
      $this->flags['title']  = "Invalid Method.";

    elseif(!$uniqueP):
      $this->flags['status'] = false ;
      $this->flags['toast']  = "error";
      $this->flags['title']  = "Wrong number of parameters.";

    elseif(!$project):
      $this->flags['status'] = false ;
      $this->flags['toast']  = "error";
      $this->flags['title']  = "Unable to locate in database.";

    elseif(!$this->request->hasFiles()):
      $this->flags['status'] = false ;
      $this->flags['toast']  = "error";
      $this->flags['title']  = "No file was submited.";

    elseif(!$this->security->checkToken()):
      $this->flags['status'] = false ;
      $this->flags['toast']  = "error";
      $this->flags['title']  = "Invalid CSRF Token.";
    endif;

    if($this->flags['status']):

      $title = $this->request->getPost("title","string");

      foreach($this->request->getUploadedFiles() as $file):
        $filename = substr(sha1(uniqid()), 0, 12).'.'.$file->getExtension();
        $file->moveTo("assets/manager/files/{$filename}");
      endforeach;

      $file = new ProjectFiles;
        $file->unique    = $this->uniqueCode("FLS");
        $file->project   = $project->_;
        $file->user      = $this->rhyno_user->_;
        $file->title     = $title;
        $file->file      = $filename;
        $file->uploaded  = (new \DateTime())->format("Y-m-d H:i:s");
      $file->save();

      $act = new ProjectActivities;
        $act->project = $project->_;
        $act->text    = "Uploaded '{$title}' to the project's files.";
        $act->user    = $this->rhyno_user->_;
        $act->date    = (new \DateTime())->format("Y-m-d H:i:s");
      $act->save();

      $this->flags['toast']      = "success";
      $this->flags['title']      = "Project file successfully uploaded!";
      $this->flags['redirect']   = "/project/{$uniqueP}/files";

    endif;

    return $this->response->setJsonContent([
      "toast"     =>  $this->flags['toast'],
      "title"     =>  $this->flags['title'],
      "redirect"  =>  $this->flags['redirect'],
      "time"      =>  $this->flags['time']
    ]);

    $this->response->send();
    $this->view->setRenderLevel(View::LEVEL_ACTION_VIEW);
  }

  public function DeleteAction()
  {
    $this->response->setContentType("application/json");

    $uniqueP = $this->dispatcher->getParam("project","string");
    $uniqueF = $this->dispatcher->getParam("file","string");

    $project = Projects::findFirstByUnique($uniqueP);
    $file    = ProjectFiles::findFirstByUnique($uniqueF);

    if(!$this->request->isPost()):
      $this->flags['status'] = false ;
      $this->flags['toast']  = "error";
      $this->flags['title']  = "Invalid Method.";

    elseif(!$uniqueP || !$uniqueF):
      $this->flags['status'] = false ;
      $this->flags['toast']  = "error";
      $this->flags['title']  = "Wrong number of parameters.";

    elseif(!$project || !$file):
      $this->flags['status'] = false ;
      $this->flags['toast']  = "error";
      $this->flags['title']  = "Unable to locate in database.";

    elseif(!$this->security->checkToken()):
      $this->flags['status'] = false ;
      $this->flags['toast']  = "error";
      $this->flags['title']  = "Invalid CSRF Token.";
    endif;

    if($this->flags['status']):

      unlink("assets/manager/files/{$file->file}");
      $file->delete();

      $act = new ProjectActivities;
        $act->project = $project->_;
        $act->text    = "Removed '{$file->title}' from the project's files.";
        $act->user    = $this->rhyno_user->_;
        $act->date    = (new \DateTime())->format("Y-m-d H:i:s");
      $act->save();

      $this->flags['toast']      = "success";
      $this->flags['title']      = "Project file successfully removed!";
      $this->flags['redirect']   = "/project/{$uniqueP}/files";

    endif;

    return $this->response->setJsonContent([
      "toast"     =>  $this->flags['toast'],
      "title"     =>  $this->flags['title'],
      "redirect"  =>  $this->flags['redirect'],
      "time"      =>  $this->flags['time']
    ]);

    $this->response->send();
    $this->view->setRenderLevel(View::LEVEL_ACTION_VIEW);
  }

  public function ModalAction()
  {
    $this->response->setContentType("application/json");

    $uniqueP = $this->dispatcher->getParam("project","string");
    $uniqueF = $this->dispatcher->getParam("file","string");
    $method  = $this->dispatcher->getParam("method","string");

    if(!$this->request->isGet()):
      $this->flags['status'] = false ;
      $this->flags['toast']  = "error";
      $this->flags['title']  = "Invalid Method.";
    endif;

    if($this->flags['status']):

      $form = new Form();
      $inputs = [];

      if($uniqueF)
      {
        $file = ProjectFiles::findFirstByUnique($uniqueF);
      }

      if($method == "remove"):

      else:
        # CREATING ELEMENTS
        $element['title'] = new Text( "title" ,[
          'label' => "File Title",
        ]);
        $element['file'] = new File( "file" ,[
          'label' => "Select File",
          'file'  => true
        ]);
      endif;

      $element['security'] = new Hidden( "security" ,[
        'name'  => $this->security->getTokenKey(),
        'value' => $this->security->getToken(),
      ]);

      # IF REQUEST IS TO CREATE JUST POPULATE WITH DEFAULT ELEMENTS
      if( $method == "create" ):
        $modal_form   = true;
        $modal_action = "/project/{$uniqueP}/files/new";
        $modal_header = "Upload project files!";

      # IF REQUEST IS TO DELETE POPULATE WITH VALJUE TO ELEMENT
      elseif ($method == "remove"):
        $modal_form   = true;
        $modal_action = "/project/{$uniqueP}/files/delete/{$uniqueF}";
        $modal_header = "Remove Project files!";

        $modal_card = [
          "content"  => "Are you sure? The selected file will me permanently removed from the server."
        ];

      endif;

      foreach($element as $e)
      {
        $form->add($e);
      }
      # POPULATE ARRAY WITH TITLE AND INPUTS FOR RENDERING
      foreach($form as $f)
      {
        array_push($inputs,[ "label" => $f->getAttribute("label") , "input" => $f->render($f->getName()) , "file" => $f->getAttribute("file") , "active" => $f->getAttribute("active") , "cl" => $f->getAttribute("cl") ]);
      }

      # RENDER
      $body = (new Mustache)->render(file_get_contents($_SERVER['DOCUMENT_ROOT']."/templates/modal.tpl"),[
        "form"    => $modal_form,
        "header"  => $modal_header,
        "action"  => $modal_action,
        "card"    => $modal_card,
        "info"    => $modal_info,
        "bottom"  => $modal_bottom,
        "inputs"  => $inputs
      ]);

    endif;

    return $this->response->setJsonContent([
      "status"    =>  $this->flags['status'],
      "data"      =>  $body
    ]);

    $this->response->send();
    $this->view->setRenderLevel(View::LEVEL_ACTION_VIEW);
  }

}
