<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\BlogPost;
use App\Models\GalleryImage;
use App\Models\Project;
use App\Models\Service;
use App\Models\TeamMember;
use App\Models\Testimonial;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        return view('pages.home', [
            'services' => Service::active()->get(),
            'featuredProjects' => Project::featured()->take(3)->get(),
            'testimonials' => Testimonial::active()->get(),
            'team' => TeamMember::active()->take(4)->get(),
            'gallery' => GalleryImage::active()->take(6)->get(),
            'latestPosts' => BlogPost::published()->latestFirst()->take(3)->get(),
            'projectCount' => Project::published()->count(),
        ]);
    }
}
