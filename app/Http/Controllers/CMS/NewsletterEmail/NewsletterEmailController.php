<?php

namespace App\Http\Controllers\CMS\NewsletterEmail;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\NewsletterEmail;
use App\Http\Requests\CMS\NewsletterEmailRequest;

class NewsletterEmailController extends Controller
{
    public function index()
    {
        return view('cms.newsletters.index', [
            'darkMenu' => true,
        ]);
    }

    public function create()
    {
        return view('cms.newsletters.create', [
            'darkMenu' => true,
        ]);
    }

    public function store(NewsletterEmailRequest $request)
    {
        try {
            NewsletterEmail::create($request->validated());
        } catch (\Throwable $th) {
            return back()->with([
                'darkMenu' => true,
                'error' => 'Falha no servidor!'
            ])->withInput();
        }

        return redirect()->route('cms.newsletters.index')->with([
            'darkMenu' => true,
            'success' => 'E-mail de Newsletter criado com sucesso!'
        ]);
    }

    public function edit(NewsletterEmail $newsletter)
    {
        return view('cms.newsletters.edit', [
            'darkMenu' => true,
            'newsletter' => $newsletter
        ]);
    }

    public function update(NewsletterEmailRequest $request, NewsletterEmail $newsletter)
    {
		try {
			$newsletter->update($request->validated());			
		} catch (\Throwable $th) {
			return back()->with([
                'darkMenu' => true,
                'error' => 'Falha no servidor!'
            ])->withInput();
		}

		return redirect()->route('cms.newsletters.index')->with([
            'darkMenu' => true,
            'success' => 'E-mail de Newsletter atualizado com sucesso!'
        ]);
    }

    public function destroy(NewsletterEmail $newsletter)
    {
        try {
            $newsletter->delete();
        } catch (\Throwable $th) {
            return back()->with([
                'darkMenu' => true,
                'error' => 'Falha no servidor!'
            ]);
        }

        return redirect()->route('cms.newsletters.index')->with([
            'darkMenu' => true,
            'success' => 'E-mail de Newsletter apagado com sucesso!'
        ]);
    }
}
