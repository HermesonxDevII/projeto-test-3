<?php

namespace App\Http\Controllers\CMS\Launch;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Requests\CMS\LaunchRequest;
use App\Models\{Launch, LaunchGallery, Plants, PlantGallery};
use App\Services\LaunchService;

class LaunchController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('cms.launch.index', [
            'darkMenu' => true,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('cms.launch.create');
    }


    public function store(LaunchRequest $request)
    {
        try {
            $launch = LaunchService::store($request);

            return redirect()->route('cms.launchs.index')->with([
                'darkMenu' => true,
                'success' => 'Lançamento criado com sucesso!'
            ]);

        } catch (\Throwable $th) {
            dd($th->getMessage());
            return back()->with([
                'darkMenu' => true,
                'error' => 'Falha no servidor!'
            ])->withInput();
        }

    }


    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $launch = Launch::findOrFail($id);

        return view('cms.launch.edit', [
            'darkMenu' => true,
            'launch' => $launch
        ]);
    }


    public function update(LaunchRequest $request, $id)
    {
        try {
            $launch = LaunchService::update($request, $id);

            return redirect()->route('cms.launchs.index')->with([
                'darkMenu' => true,
                'success' => 'Lançamento atualizado com sucesso!'
            ]);

        } catch (\Throwable $th) {
            dd($th->getMessage());
            return back()->with([
                'darkMenu' => true,
                'error' => 'Falha no servidor!'
            ])->withInput();
        }

    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        DB::beginTransaction();

        try {

            $launch = Launch::findOrFail($id);

            if(isset($launch->launchGallery)){
                $launch->launchGallery()->delete();
            }

            if(isset($launch->plants)){
                foreach($launch->plants as $plant){
                    $plant->plantGallery()->delete();
                }
                $launch->plants()->delete();
            }

            $launch->delete();
            DB::commit();

            return redirect()->route('cms.launchs.index')->with([
            'darkMenu' => true,
                'success' => "Lançamento apagado com sucesso!"
            ]);

        } catch (\Throwable $th) {
            DB::rollback();

            return back()->with([
                'darkMenu' => true,
                'error' => 'Falha no servidor!'
            ]);
        }

    }
}
