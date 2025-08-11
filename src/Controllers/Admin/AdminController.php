<?php

namespace Azuriom\Plugin\CaseOpener\Controllers\Admin;

use Azuriom\Http\Controllers\Controller;
use Azuriom\Models\Setting;
use Azuriom\Plugin\CaseOpener\Models\Items;
use Illuminate\Http\Request;
use Azuriom\Plugin\CaseOpener\Models\Logs;

class AdminController extends Controller
{
    /**
     * Show the home admin page of the plugin.
     */
    public function index()
    {
        // Récupère toutes les données de myDaily
        $allItems = Items::all();
        $logs = Logs::all();

        return view('case-opener::admin.index', [
            'price_spin' =>  setting('caseopener.price_spin', 0),
            'items' => $allItems,
            'logs' => $logs
        ]);
    }

    public function setting(Request $request): \Illuminate\Http\RedirectResponse
    {
        $this->validate($request, [
            'price_spin' => ['numeric', 'min:0'],
        ]);


        Setting::updateSettings([
            'case-opener.price_spin' => $request->input('price_spin'),
        ]);

        return redirect()->route('case-opener.admin.index')
            ->with('success', trans('admin.settings.updated'));
    }

    public function delete($id)
    {
        $item = Items::findOrFail($id);
        $item->delete();

        return redirect()->route('case-opener.admin.index')->with('success', trans('case-opener::messages.good-delete'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            // 'image' => ['required', 'string'],
            'rent' => ['required', 'string'], // rent = rareté
            'is_item' => ['required', 'boolean'],
            'price' => ['required', 'numeric', 'min:0'],
        ]);

        Items::create([
            'name' => $request->input('name'),
            'image' => $request->input('image'),
            'rent' => $request->input('rent'),
            'is_item' => $request->input('is_item'),
            'price' => $request->input('price'),
        ]);

        return redirect()->route('case-opener.admin.index')->with('success', trans('case-opener::messages.good-add'));
    }
}
