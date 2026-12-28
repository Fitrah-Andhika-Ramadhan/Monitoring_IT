<?php

namespace App\Http\Controllers;

use App\Models\Release;

class DocsController extends Controller
{
    public function index()
    {
        // Daftar sistem utama yang perlu dokumentasi
        // Ini data master — tidak akan berubah kecuali ditambah sistem baru
        $systems = [
            ['name'=>'Career RC3ID / ATS',     'docs'=>'README, API docs, skema DB',         'key'=>'career'],
            ['name'=>'rc3id.unpad.ac.id',       'docs'=>'README, panduan deploy, arsitektur', 'key'=>'rc3id'],
            ['name'=>'SiGaP TB Portal',         'docs'=>'README, panduan admin, arsitektur',  'key'=>'sigaptb'],
            ['name'=>'Aplikasi internal RC3ID', 'docs'=>'README',                             'key'=>'internal'],
            ['name'=>'API integrasi',            'docs'=>'Endpoint docs, contoh request',      'key'=>'api'],
        ];

        // Ambil rilis terbaru per sistem untuk referensi
        $latestReleases = Release::where('status','production')
            ->latest('deployed_at')
            ->get()
            ->groupBy('system');

        return view('docs.index', compact('systems','latestReleases'));
    }
}
