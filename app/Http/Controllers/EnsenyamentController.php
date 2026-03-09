<?php

namespace App\Http\Controllers;

use App\Models\Ensenyament;
use Illuminate\Http\Request;

class EnsenyamentController extends Controller
{
	/**
	 * Display a listing of the resource.
	 */
	public function index()
	{
		$ensenyaments = Ensenyament::paginate(10);
		return view("ensenyament", compact("ensenyaments"));
	}

	/**
	 * Show the form for creating a new resource.
	 */
	public function create()
	{
		$ensenyament = new Ensenyament;
		$title = __("Afegir ensenyament");
		$textButton = __("Afegir");
		$route = route("ensenyament.store");
		return view("ensenyament.create", compact("ensenyament", "title", "textButton", "route"));
	}

	/**
	 * Store a newly created resource in storage.
	 */
	public function store(Request $request)
	{
		$request->validate([
			"nom" => "required",
		]);

		Ensenyament::create($request->all());

		return redirect(route("ensenyament.index"))
			->with("success", __("L'ensenyament " . $request->nom . " s'ha afegit correctament!"));
	}

	/**
	 * Display the specified resource.
	 */
	public function show(Ensenyament $ensenyament)
	{
		//
	}

	/**
	 * Show the form for editing the specified resource.
	 */
	public function edit(Ensenyament $ensenyament)
	{
		$update = true;
		$title = __("Editar ensenyament");
		$textButton = __("Actualitzar");
		$route = route("ensenyament.update", ["ensenyament" => $ensenyament]);
		return view("ensenyament.edit", compact("ensenyament", "update", "title", "textButton", "route"));
	}

	/**
	 * Update the specified resource in storage.
	 */
	public function update(Request $request, Ensenyament $ensenyament)
	{
		$request->validate([
			"nom" => "required",
		]);

		$ensenyament->update($request->all());

		return back()
			->with("success", __("L'ensenyament " . $request->nom . " s'ha actualitzat correctament!"));
	}

	/**
	 * Remove the specified resource from storage.
	 */
	public function destroy(Ensenyament $ensenyament)
	{
		$ensenyament->delete();
		return back()->with("success", __("L'ensenyament " . $ensenyament->nom . " s'ha eliminat correctament"));
	}
}
