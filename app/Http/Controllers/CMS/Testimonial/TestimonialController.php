<?php

namespace App\Http\Controllers\CMS\Testimonial;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\CMS\TestimonialRequest;

use App\Models\Testimonial;

class TestimonialController extends Controller
{    
    public function index(Request $request)
    {
        return view('cms.testimonials.index', [
            'darkMenu' => true,
        ]);
    }

    public function create(Request $request)
    {
        return view('cms.testimonials.create', [
            'darkMenu' => true,
        ]);
    }

    public function store(TestimonialRequest $request)
    {
        try {
            Testimonial::create($request->validated());
        } catch (\Throwable $th) {
            return back()->with([
                'darkMenu' => true,
                'error' => 'Falha no servidor!'
            ])->withInput();
        }

        return redirect()->route('cms.testimonials.index')->with([
            'darkMenu' => true,
            'success' => 'Depoimento criado com sucesso!'
        ]);
    }

    public function edit(Testimonial $testimonial)
    {
        return view('cms.testimonials.edit', [
            'darkMenu' => true,
            'testimonial' => $testimonial,
        ]);
    }

    public function update(Testimonial $testimonial, TestimonialRequest $request)
    {
        try {
            $testimonialRequest = $request->validated();

            $testimonial->name = $testimonialRequest['name'];
            $testimonial->testimonial = $testimonialRequest['testimonial'];
            $testimonial->display_on_home_page = isset($testimonialRequest['display_on_home_page']) ? true : false;
            $testimonial->display_on_announce_page = isset($testimonialRequest['display_on_announce_page']) ? true : false;

            $testimonial->save();

        } catch (\Throwable $th) {
            return back()->with([
                'darkMenu' => true,
                'error' => 'Falha no servidor!'
            ])->withInput();
        }

        return redirect()->route('cms.testimonials.index')->with([
            'darkMenu' => true,
            'success' => 'Depoimento atualizado com sucesso!'
        ]);
    }

    public function destroy(Testimonial $testimonial)
    {
        try {
            $testimonial->delete();
        } catch (\Throwable $th) {
            return back()->with([
                'darkMenu' => true,
                'error' => 'Falha no servidor!'
            ]);
        }

        return redirect()->route('cms.testimonials.index')->with([
            'darkMenu' => true,
            'success' => 'Depoimento apagado com sucesso!'
        ]);
    }
}
