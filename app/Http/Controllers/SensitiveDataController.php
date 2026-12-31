<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Contracts\SensitiveData\Resolvers\DataFormRequest;
use App\Contracts\SensitiveData\Resolvers\DataModel;
use App\Contracts\SensitiveData\Resolvers\DataRegistrar;
use App\Contracts\SensitiveData\Resolvers\DataResource;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;

class SensitiveDataController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(DataResource $resource): Response
    {
        return Inertia::render('SET-COMPONENT-NAME', [
            'resource' => $resource->get()
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // TODO: Remove this method if it is unnecessary.
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(DataFormRequest $request, DataRegistrar $registrar)
    {
        DB::transaction(function () use ($request, $registrar) {
            $registrar->store($request->get());
        });

        // TODO: Return the operation result to the client.
        return back();
    }

    /**
     * Display the specified resource.
     */
    public function show(DataResource $resource): Response
    {
        // TODO: Return simple modal data without an Inertia response.

        return Inertia::render('', [
            'resource' => $resource->get()
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(DataResource $resource): Response
    {
        // TODO: Return simple modal data without an Inertia response.

        return Inertia::render('', [
            'resource' => $resource->get()
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(DataFormRequest $request, DataRegistrar $registrar, DataModel $model)
    {
        DB::transaction(function () use ($request, $registrar, $model) {
            $registrar->update($request->get(), $model->get());
        });

        // TODO: Return the operation result to the client.
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(DataModel $model)
    {
        $model->get()->delete();

        // TODO: Return the operation result to the client.
    }
}
