<?php

namespace App\Models;

use CodeIgniter\Model;

class EquipmentFixModel extends Model
{
    protected $table = 'tb_equipment_fix';
    protected $primaryKey = 'id_equipment_fix';

    protected $useSoftDeletes = true;

    protected $allowedFields = ['id_plant', 'type_equipment', 'no_spk', 'no_batch', 'code_formula', 'name_equipment', 'status_equipment', 'line_equipment', 'date_equipment', 'time_equipment', 'duration_equipment', 'target_equipment', 'actual_equipment', 'deleted_at', 'is_adjusted'];

    protected $useTimestamps = true;
}
