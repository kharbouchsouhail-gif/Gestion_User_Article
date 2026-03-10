<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Artical;

class articalController extends Controller
{
    function addArtical(Request $request)
    {
        $artical = Artical::create([
            'title' => $request->input("title"),
            'body' => $request->input("body"),
        ]);
        return $artical;
    }

    function getAllArtical()
    {
        $artical = Artical::all();
        return $artical;
    }

    function getArticalById($id)
    {
        $artical = Artical::find($id);
        if (!$artical) {
            return response()->json(['message' => 'Artical not found'], 404);
        } else {
            return Artical::find($id);
        }

    }
    function deleteArticalById($id)
    {

        $artical = Artical::find($id);
        if ($artical) {
            $artical->delete();
            return response()->json(['message' => 'Artical deleted successfully']);
        } else {
            return response()->json(['message' => 'Artical not found'], 404);
        }
    }

    function updateArticalById(Request $request, $id)
    {
        $artical = Artical::find($id);
        if ($artical) {
            $artical->title = $request->input('title');// for geting the body param from the request 
            $artical->body = $request->input('body');
            $artical->save();
            return response()->json(['message' => 'Artical updated successfully']);
        } else {
            return response()->json(['message' => 'Artical not found'], 404);
        }

    }
}
