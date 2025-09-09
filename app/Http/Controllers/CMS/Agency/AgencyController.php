<?php

namespace App\Http\Controllers\CMS\Agency;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

use App\Models\Agency;
use App\Models\AgencyDepartment;
use App\Http\Requests\CMS\AgencyRequest;
use DB;

class AgencyController extends Controller
{
    public function index()
    {
        return view('cms.agencies.index', [
            'darkMenu' => true,
        ]);
    }

    public function create()
    {
        return view('cms.agencies.create', [
            'darkMenu' => true,
            'agencyDepartments' => [],
            'agencySchedules' => []
        ]);
    }

    public function store(AgencyRequest $request)
    {
        DB::beginTransaction();

        try {
            [
                'agency' => $agencyRequest, 
                'agency_departments' => $agencyDepartmentsRequest ,
                'agency_schedules' => $agencySchedulesRequest ,
            ] = $request->safe()->except('_token');
            
            $agency = new Agency;
            $agency->name = $agencyRequest['name'];
            $agency->agency_crm_id = $agencyRequest['agency_crm_id'];
            $agency->address = $agencyRequest['address'];
            $agency->whatsapp = $agencyRequest['whatsapp'];
            $agency->email = $agencyRequest['email'];
            $agency->save();

            if ($request->hasFile('agency.photo') && $request->file('agency.photo')->isValid()) {
                $agency->photo = $agencyRequest['photo']->store("agencies/$agency->id", "public");
            }

            $agency->save();

            $agency->departments()->createMany($agencyDepartmentsRequest);

            $agency->schedules()->createMany($agencySchedulesRequest);

            DB::commit();
            
        } catch (\Throwable $th) {
            DB::rollback();

            return back()->with([
                'darkMenu' => true,
                'error' => 'Falha no servidor!'
            ])->withInput();
        }

        return redirect()->route('cms.agencies.index')->with([
            'darkMenu' => true,
            'success' => 'Agência criada com sucesso!'
        ]);
    }

    public function edit(Agency $agency)
    {
        return view('cms.agencies.edit', [
            'darkMenu' => true,
            'agency' => $agency,            
            'agencyDepartments' => $agency->departments,
            'agencySchedules' => $agency->schedules,
        ]);
    }

    public function update(AgencyRequest $request, Agency $agency)
    {
        DB::beginTransaction();

        try {
            [ 
                'agency' => $agencyRequest, 
                'agency_departments' => $agencyDepartmentsRequest,
                'agency_schedules' => $agencySchedulesRequest
            ] = $request->safe()->except('_token');

            $agency->name = $agencyRequest['name'];
            $agency->agency_crm_id = $agencyRequest['agency_crm_id'];
            $agency->address = $agencyRequest['address'];
            $agency->whatsapp = $agencyRequest['whatsapp'];
            $agency->email = $agencyRequest['email'];
            $agency->save();

            if ($request->hasFile('agency.photo') && $request->file('agency.photo')->isValid()) {
                Storage::disk('public')->delete($agency->photo);
                $agency->photo = $agencyRequest['photo']->store("agencies/$agency->id", "public");
            }
            
            $agency->save();

            // beggining departments
            $agencyDepartmentsIds = [];

            foreach ($agencyDepartmentsRequest as $agencyDepartment) {
                $agencyDepartmentCreatedOrUpdated = $agency->departments()->updateOrCreate([
                    'id' => $agencyDepartment['id']
                ], $agencyDepartment);
                
                array_push($agencyDepartmentsIds, $agencyDepartmentCreatedOrUpdated->id);
            }

            $agency->departments()->whereNotIn('id', $agencyDepartmentsIds)->delete();
            //end departments

            //beggining schedules
            $agencySchedulesIds = [];
            foreach ($agencySchedulesRequest as $agencySchedules) {
                $agencySchedulesCreatedOrUpdated = $agency->schedules()->updateOrCreate([
                    'id' => $agencySchedules['id']
                ], $agencySchedules);
                array_push($agencySchedulesIds, $agencySchedulesCreatedOrUpdated->id);
            }
            $agency->schedules()->whereNotIn('id', $agencySchedulesIds)->delete();
            //end schedules

            DB::commit();
            
        } catch (\Throwable $th) {

            dd($th);
            DB::rollback();

            return back()->with([
                'darkMenu' => true,
                'error' => 'Falha no servidor!'
            ])->withInput();
        }

        return redirect()->route('cms.agencies.index')->with([
            'darkMenu' => true,
            'success' => 'Agência atualizada com sucesso!'
        ]);
    }

    public function destroy(Agency $agency)
    {
        DB::beginTransaction();

        try {
            $agency->departments()->delete();
            $agency->schedules()->delete();
            $agency->delete();

            DB::commit();

        } catch (\Throwable $th) {
            DB::rollback();

            return back()->with([
                'darkMenu' => true,
                'error' => 'Falha no servidor!'
            ]);
        }

        return redirect()->route('cms.agencies.index')->with([
            'darkMenu' => true,
            'success' => 'Agência apagada com sucesso!'
        ]);
    }
}
