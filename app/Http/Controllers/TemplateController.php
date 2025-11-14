<?php

namespace App\Http\Controllers;

use App\Models\Template;
use Illuminate\Http\Request;
use Inertia\Inertia;

class TemplateController extends Controller
{
    public function index(Request $request)
    {
        $category = $request->query('category');
        
        $query = Template::where('is_active', true);
        
        if ($category) {
            $query->where('category', $category);
        }
        
        $templates = $query->orderBy('created_at', 'desc')->get();
        
        return response()->json($templates);
    }

    public function show($id)
    {
        $template = Template::findOrFail($id);
        
        return response()->json($template);
    }
}
