<?php

namespace App\Http\Controllers;

use App\Models\EnglishHour;
use App\Services\EnglishHourService;
use App\Http\Requests\StoreEnglishHourRequest;
use App\Http\Requests\UpdateEnglishHourRequest;
use Illuminate\Http\Request;

class EnglishHourController extends Controller
{
    private EnglishHourService $service;

    public function __construct(EnglishHourService $service)
    {
        $this->middleware('auth');
        $this->service = $service;
    }

    public function index(Request $request)
    {
        $hours = $this->service->list($request->only(['tipo', 'from', 'to']));
        return view('english_hours.index', compact('hours'));
    }

    public function create()
    {
        return view('english_hours.create');
    }

    public function store(StoreEnglishHourRequest $request)
    {
        $this->service->create($request->validated());

        return redirect()
            ->route('english_hours.index')
            ->with('success', 'Horas registradas com sucesso.');
    }

    public function edit(EnglishHour $englishHour)
    {
        return view('english_hours.edit', compact('englishHour'));
    }

    public function update(UpdateEnglishHourRequest $request, EnglishHour $englishHour)
    {
        $this->service->update($englishHour, $request->validated());

        return redirect()
            ->route('english_hours.index')
            ->with('success', 'Registro atualizado.');
    }

    public function destroy(EnglishHour $englishHour)
    {
        $this->service->delete($englishHour);

        return redirect()
            ->route('english_hours.index')
            ->with('success', 'Registro excluído.');
    }

    public function totals()
    {
        $totais = $this->service->totals();
        return view('english_hours.totals', compact('totais'));
    }
}
