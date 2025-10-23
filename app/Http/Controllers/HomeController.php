<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\About;
use App\Models\Contact;
use App\Models\Slider;
use App\Models\Service;
use App\Models\Portfolio;
use App\Models\Client;
use App\Models\Team;
use App\Models\Career;
use App\Models\Publikasi;
use App\Models\Laporan;
use App\Models\Kategori_Laporan;


class HomeController extends Controller
{
    public function index()
    {
        $sliders = Slider::all();
        $about = About::first();
        $services = Service::all();
        $portfolios = Portfolio::all();
        $clients = Client::all();
        $contact = Contact::first();
        

        return view('home.index', compact(
            'sliders',
            'about',
            'services',
            'portfolios',
            'clients',
            'contact',
            
        ));
    }

    public function about()
    {
        $about = About::first();
        $clients = Client::all();
        $teams = Team::all();
        $contact = Contact::first();
        $services = Service::all();

        return view('home.about', compact(
            'about',
            'clients',
            'teams',
            'contact',
            'services',
        ));
    }

    public function team()
    {
        $teams = Team::all();
        $contact = Contact::first();
        $services = Service::all();

        return view('home.team', compact(
            'teams',
            'contact',
            'services',
        ));
    }

    public function portfolio()
    {
        $portfolio = Portfolio::latest()->take(6)->get();
        $contact = Contact::first();
        $services = Service::all();

        return view('home.portfolio', compact(
            'portfolio',
            'contact',
            'services',
        ));
    }

    public function contact()
    {
        $contact = Contact::first();
        $services = Service::all();

        return view('home.contact', compact(
            'contact',
            'services',
        ));
    }

  

    public function services()
    {
        $services = Service::all();
        $contact = Contact::first();

        return view('home.services', compact(
            'services',
            'contact',
        ));
    }
       public function career()
    {
        $career = Career::all();

        return view('home.careers',compact(
            'career'));
    }
     public function publikasi()
    {
        $publikasi = Publikasi::all();
        $contact = Contact::first();

        return view('home.publikasi',compact(
            'publikasi',
            'contact',
        ));
    }

      public function laporan()
  {
        // GANTI LOGIKA LAMA dengan yang baru ini:
        $kategories = Kategori_Laporan::with('laporans')->get();
        return view('laporan', ['kategories' => $kategories]);
    }

}
