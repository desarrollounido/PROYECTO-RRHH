<?php

namespace App\Repositories\Eloquent;

use App\Models\Arl;
use App\Repositories\Interfaces\ArlInterface;

class ArlRepository implements ArlInterface
{
    public function getAllArls()
    {
        return Arl::all();
    }

    public function getArlById($id)
    {
        return Arl::find($id);
    }

    public function createArl(array $data)
    {
        return Arl::create($data);
    }

    public function updateArl($id, array $data)
    {
        $arl = Arl::find($id);
        if (!$arl) {
            return null;
        }

        $arl->update($data);
        return $arl;
    }

    public function deleteArl($id)
    {
        $arl = Arl::find($id);
        if (!$arl) {
            return false;
        }

        $arl->delete();
        return true;
    }
}