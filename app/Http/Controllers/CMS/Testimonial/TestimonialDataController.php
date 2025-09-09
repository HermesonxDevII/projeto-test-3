<?php

namespace App\Http\Controllers\CMS\Testimonial;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\Request;
use DataTables;

use App\Models\Testimonial;

class TestimonialDataController extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function __invoke(Request $request)
    {
      return DataTables::of(Testimonial::all())
        ->addColumn('edit_route', function($testimonial) {
          return route('cms.testimonials.edit', $testimonial->id);
        })
        ->addColumn('delete_route', function($testimonial) {
          return route('cms.testimonials.destroy', $testimonial->id);
        })
        ->make(true);
    }
}
