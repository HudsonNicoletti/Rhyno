<?php 

use Phalcon\Db\Column;
use Phalcon\Db\Index;
use Phalcon\Db\Reference;
use Phalcon\Mvc\Model\Migration;

class TicketResponsesMigration_100 extends Migration
{

    public function up()
    {
        $this->morphTable(
            'ticket_responses',
            array(
            'columns' => array(
                new Column(
                    '_',
                    array(
                        'type' => Column::TYPE_INTEGER,
                        'notNull' => true,
                        'autoIncrement' => true,
                        'size' => 10,
                        'first' => true
                    )
                ),
                new Column(
                    'ticket',
                    array(
                        'type' => Column::TYPE_INTEGER,
                        'notNull' => true,
                        'size' => 10,
                        'after' => '_'
                    )
                ),
                new Column(
                    'user',
                    array(
                        'type' => Column::TYPE_INTEGER,
                        'notNull' => true,
                        'size' => 10,
                        'after' => 'ticket'
                    )
                ),
                new Column(
                    'text',
                    array(
                        'type' => Column::TYPE_TEXT,
                        'size' => 1,
                        'after' => 'user'
                    )
                ),
                new Column(
                    'file',
                    array(
                        'type' => Column::TYPE_VARCHAR,
                        'size' => 60,
                        'after' => 'text'
                    )
                ),
                new Column(
                    'date',
                    array(
                        'type' => Column::TYPE_DATETIME,
                        'size' => 1,
                        'after' => 'file'
                    )
                )
            ),
            'indexes' => array(
                new Index('PRIMARY', array('_'))
            ),
            'options' => array(
                'TABLE_TYPE' => 'BASE TABLE',
                'AUTO_INCREMENT' => '1',
                'ENGINE' => 'InnoDB',
                'TABLE_COLLATION' => 'latin1_swedish_ci'
            )
        )
        );
    }
}
