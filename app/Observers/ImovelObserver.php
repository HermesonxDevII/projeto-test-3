<?php

namespace App\Observers;

use App\Models\CRM\Imovel;
use Illuminate\Support\Facades\Cache;

class ImovelObserver
{
    /**
     * Handle the Imovel "created" event.
     *
     * @param  \App\Models\CRM\Imovel  $imovel
     * @return void
     */
    public function created(Imovel $imovel)
    {
        //
    }

    /**
     * Handle the Imovel "updated" event.
     *
     * @param  \App\Models\CRM\Imovel  $imovel
     * @return void
     */
    public function updated(Imovel $imovel)
    {
        Cache::forget("imovel_show_{$imovel->id}_finalidade_default");
        Cache::forget("imovel_show_{$imovel->id}_finalidade_1");
        Cache::forget("imovel_show_{$imovel->id}_finalidade_2");
        Cache::forget("imovel_show_{$imovel->id}_launch");
    }

    /**
     * Handle the Imovel "deleted" event.
     *
     * @param  \App\Models\CRM\Imovel  $imovel
     * @return void
     */
    public function deleted(Imovel $imovel)
    {
        Cache::forget("imovel_show_{$imovel->id}_finalidade_default");
        Cache::forget("imovel_show_{$imovel->id}_finalidade_1");
        Cache::forget("imovel_show_{$imovel->id}_finalidade_2");
        Cache::forget("imovel_show_{$imovel->id}_launch");
    }

    /**
     * Handle the Imovel "restored" event.
     *
     * @param  \App\Models\CRM\Imovel  $imovel
     * @return void
     */
    public function restored(Imovel $imovel)
    {
        //
    }

    /**
     * Handle the Imovel "force deleted" event.
     *
     * @param  \App\Models\Models\CRM\Imovel  $imovel
     * @return void
     */
    public function forceDeleted(Imovel $imovel)
    {
        //
    }
}
