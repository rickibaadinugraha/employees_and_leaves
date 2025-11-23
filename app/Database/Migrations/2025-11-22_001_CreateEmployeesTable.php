<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateEmployeesTable extends Migration
{
  public function up()
  {
    $this->forge->addField([
      'id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
      'nip' => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => false],
      'name' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => false],
      'position' => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
      'created_at' => ['type' => 'DATETIME', 'null' => true],
      'updated_at' => ['type' => 'DATETIME', 'null' => true],
    ]);
    $this->forge->addKey('id', true);
    $this->forge->addKey('nip');
    $this->forge->createTable('employees');
  }

  public function down()
  {
    $this->forge->dropTable('employees');
  }
}
