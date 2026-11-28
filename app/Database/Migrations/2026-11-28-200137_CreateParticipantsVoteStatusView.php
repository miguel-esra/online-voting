<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateParticipantsVoteStatusView extends Migration
{
    public function up()
    {
        $sql = "
            CREATE OR REPLACE VIEW vw_participants_vote_status AS
            SELECT
                v.id,
                v.name,
                v.user_id,
                v.status,
                v.parent_name,
                CASE
                    WHEN EXISTS (SELECT 1 FROM results r WHERE r.user_id = v.user_id) 
                    THEN 1
                    ELSE 0
                END AS has_voted
            FROM voters v
        ";

        $this->db->query($sql);
    }

    public function down()
    {
        $this->db->query("DROP VIEW IF EXISTS vw_participants_vote_status");
    }
}
