<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class EquipmentFix extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id_equipment_fix' => [
                'type' => 'INT',
                'null' => false,
                'auto_increment' => true,
            ],
            'id_plant' => [
                'type' => 'INT',
                'null' => false,
            ],
            'type_equipment' => [
                'type' => 'VARCHAR',
                'constraint' => 50,
                'null' => false,
            ],
            'no_spk' => [
                'type' => 'VARCHAR',
                'constraint' => 150,
                'null' => false,
            ],
            'no_batch' => [
                'type' => 'VARCHAR',
                'constraint' => 150,
                'null' => false,
            ],
            'code_formula' => [
                'type' => 'VARCHAR',
                'constraint' => 150,
                'null' => false,
            ],
            'name_equipment' => [
                'type' => 'VARCHAR',
                'constraint' => 150,
                'null' => false,
            ],
            'status_equipment' => [
                'type' => 'VARCHAR',
                'constraint' => 20,
                'null' => false,
            ],
            'line_equipment' => [
                'type' => 'VARCHAR',
                'constraint' => 20,
                'null' => false,
            ],
            'date_equipment' => [
                'type' => 'DATE',
                'null' => false,
            ],
            'time_equipment' => [
                'type' => 'TIME',
                'null' => false,
            ],
            'duration_equipment' => [
                'type' => 'TIME',
                'null' => true,
            ],
            'target_equipment' => [
                'type' => 'float',
                'null' => true,
            ],
            'actual_equipment' => [
                'type' => 'float',
                'null' => true,
            ],
            'is_adjusted' => [
                'type' => 'int',
                'null' => false,
                'default' => 0,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'deleted_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);
        $this->forge->addPrimaryKey('id_equipment_fix');
        $this->forge->createTable('tb_equipment_fix');
    }

    public function down()
    {
        $this->forge->dropTable('tb_equipment_fix');
    }
}
