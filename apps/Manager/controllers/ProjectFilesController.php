<?php

namespace Manager\Controllers;

use Manager\Models\Logs         as Logs,
    Manager\Models\ProjectFiles as ProjectFiles,
    Manager\Models\ProjectTypes as ProjectTypes,
    Manager\Models\ProjectActivities as ProjectActivities,
    Manager\Models\Projects     as Projects;

use Mustache_Engine as Mustache;

use Phalcon\Forms\Form,
    Phalcon\Forms\Element\Text,
    Phalcon\Forms\Element\Textarea,
    Phalcon\Forms\Element\Password,
    Phalcon\Forms\Element\Select,
    Phalcon\Forms\Element\File,
    Phalcon\Forms\Element\Hidden;

class ProjectFilesController extends ControllerBase
{
  public function IndexAction()
  {
    $id = $this->dispatcher->getParam("project","int");

    $project = Projects::findFirst($id);
    $files = ProjectFiles::query()
    ->columns([
      'Manager\Models\ProjectFiles._',
      'Manager\Models\ProjectFiles.project',
      'Manager\Models\ProjectFiles.title',
      'Manager\Models\ProjectFiles.file',
      'Manager\Models\ProjectFiles.uploaded',
      'Manager\Models\ProjectFiles.user',
      'CONCAT(COALESCE(Manager\Models\Team.name,""),COALESCE(Manager\Models\Clients.name,"")) AS name',
      'CONCAT(COALESCE(Manager\Models\Team.image,""),COALESCE(Manager\Models\Clients.image,"")) AS image',
    ])
    ->leftJoin('Manager\Models\Team', 'Manager\Models\Team.uid = Manager\Models\ProjectFiles.user')
    ->leftJoin('Manager\Models\Clients', 'Manager\Models\Clients.uid = Manager\Models\ProjectFiles.user')
    ->where("Manager\Models\ProjectFiles.project = :project:")
    ->orderBy("uploaded DESC ,  title ASC")
    ->bind(["project" => $id ])
    ->execute();
    # use uid because clients can upload to

    $this->view->files = $files;
    $this->view->project = $project;
    $this->view->pick("projects/files");
  }

  public function NewAction()
  {
    $this->response->setContentType("application/json");

    if(!$this->request->isPost()):
      $this->flags['status'] = false ;
      $this->flags['toast']  = "error";
      $this->flags['title']  = "Invalid Method.";

    elseif(!$this->dispatcher->getParam("project","int")):
      $this->flags['status'] = false ;
      $this->flags['toast']  = "error";
      $this->flags['title']  = "No project was assigned.";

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

      $id = $this->dispatcher->getParam("project","int");
      $user  = $this->session->get($this->rhyno_token);
      $title = $this->request->getPost("title","string");

      foreach($this->request->getUploadedFiles() as $file):
        $filename = substr(sha1(uniqid()), 0, 12).'.'.$file->getExtension();
        $file->moveTo("assets/manager/files/{$filename}");
      endforeach;

      $file = new ProjectFiles;
        $file->project   = $id;
        $file->user      = $user;
        $file->title     = $title;
        $file->file      = $filename;
        $file->uploaded  = (new \DateTime())->format("Y-m-d H:i:s");
      $file->save();

      $act = new ProjectActivities;
        $act->project = $id;
        $act->text    = "Uploaded '{$title}' to the project's files.";
        $act->user    = $user;
        $act->date    = (new \DateTime())->format("Y-m-d H:i:s");
      $act->save();

      $this->flags['toast']      = "success";
      $this->flags['title']      = "Project file successfully uploaded!";
      $this->flags['redirect']   = "/project/files/{$id}";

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

    if(!$this->request->isPost()):
      $this->flags['status'] = false ;
      $this->flags['toast']  = "error";
      $this->flags['title']  = "Invalid Method.";

    elseif(!$this->security->checkToken()):
      $this->flags['status'] = false ;
      $this->flags['toast']  = "error";
      $this->flags['title']  = "Invalid CSRF Token.";
    endif;

    if($this->flags['status']):

      $id = $this->dispatcher->getParam("file","int");
      $user  = $this->session->get($this->rhyno_token);

      $file = ProjectFiles::findFirst($id);
      $file->delete();

      unlink("assets/manager/files/{$file->file}");


      $act = new ProjectActivities;
        $act->project = $file->project;
        $act->text    = "Removed '{$file->title}' from the project's files.";
        $act->user    = $user;
        $act->date    = (new \DateTime())->format("Y-m-d H:i:s");
      $act->save();

      $this->flags['toast']      = "success";
      $this->flags['title']      = "Project file successfully removed!";
      $this->flags['redirect']   = "/project/files/{$file->project}";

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

    if(!$this->request->isGet()):
      $this->flags['status'] = false ;
      $this->flags['toast']  = "error";
      $this->flags['title']  = "Invalid Method.";
    endif;

    if($this->flags['status']):

      $form = new Form();
      $inputs = [];
      $pid = $this->dispatcher->getParam("project","int");
      $uid = $this->dispatcher->getParam("file","int");
      $method = $this->dispatcher->getParam("method","string");

      if($uid)
      {
        $file = ProjectFiles::findFirst($uid);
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
        $modal_action = "/project/files/new/{$pid}";
        $modal_header = "Upload project files!";

        foreach($element as $e)
        {
          $form->add($e);
        }

      # IF REQUEST IS TO DELETE POPULATE WITH VALJUE TO ELEMENT
      elseif ($method == "remove"):
        $modal_form   = true;
        $modal_action = "/project/files/delete/{$uid}";
        $modal_header = "Remove Project files!";

        $modal_card = [
          "content"  => "Are you sure? The selected file will me permanently removed from the server."
        ];

        foreach($element as $e)
        {
          $form->add($e);
        }

      endif;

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

  public function RequestFileAction()
  {
    $this->response->setContentType("application/json");

    if(!$this->request->isGet()):
      $this->flags['status'] = false ;
      $this->flags['toast']  = "error";
      $this->flags['title']  = "Invalid Method.";

    elseif(!$this->dispatcher->getParam("file")):
      $this->flags['status'] = false ;
      $this->flags['toast']  = "error";
      $this->flags['title']  = "Wrong number of parameters.";

    elseif(!file_exists($_SERVER['DOCUMENT_ROOT']."/public/assets/manager/files/".$this->dispatcher->getParam("file"))):
      $this->flags['status'] = false ;
      $this->flags['toast']  = "error";
      $this->flags['title']  = "File does not exits.";
    endif;

    if($this->flags['status'])
    {
      $this->flags['toast']    = "success";
      $this->flags['title']    = "File Downloading!";
      $this->flags['redirect'] = "/download/file/".$this->dispatcher->getParam("file");
    }

    return $this->response->setJsonContent([
      "toast"     =>  $this->flags['toast'],
      "title"     =>  $this->flags['title'],
      "redirect"  =>  $this->flags['redirect'],
      "time"      =>  $this->flags['time']
    ]);

    $this->response->send();
    $this->view->setRenderLevel(View::LEVEL_ACTION_VIEW);
  }

  public function DownloadFileAction()
  {
    # maybe do a auth
    $filename = $this->dispatcher->getParam("file","string");
    $mime     = mime_content_type($_SERVER['DOCUMENT_ROOT']."/public/assets/manager/files/{$filename}");

    $this->response->setContentType($mime);
    $this->response->setHeader("Content-Disposition", "attachment; filename='{$filename}'");
    $file = file_get_contents($_SERVER['DOCUMENT_ROOT']."/public/assets/manager/files/{$filename}");
    return $this->response->setContent($file);
  }
}
