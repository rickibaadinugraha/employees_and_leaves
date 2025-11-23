<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateLeavesTable extends Migration
{
  public function up()
  {
    $this->forge->addField([
      'id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
      'employee_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
      'nip' => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => false],
      'employee_name' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => false],
      'leave_date' => ['type' => 'DATE', 'null' => false],
      'notes' => ['type' => 'TEXT', 'null' => true],
      'created_at' => ['type' => 'DATETIME', 'null' => true],
    ]);
    $this->forge->addKey('id', true);
    $this->forge->createTable('leaves');
  }

  public function down()
  {
    $this->forge->dropTable('leaves');
  }
}
