<?php

namespace Nodeloc\Referral;

use Flarum\Database\AbstractRepository;

class ReferralRecordRepository extends AbstractRepository
{
    protected $table = 'referral_records';

    public function create(array $data)
    {
        // Create a new referral record in the database
        return $this->getConnection()->table($this->table)->insert($data);
    }

    public function find($id)
    {
        // Find a referral record by its ID
        return $this->getConnection()->table($this->table)->find($id);
    }

    public function update($id, array $data)
    {
        // Update an existing referral record
        return $this->getConnection()->table($this->table)->where('id', $id)->update($data);
    }

    public function delete($id)
    {
        // Delete a referral record by its ID
        return $this->getConnection()->table($this->table)->where('id', $id)->delete();
    }

    public function all()
    {
        // Retrieve all referral records
        return $this->getConnection()->table($this->table)->get();
    }
}