<?php
namespace App\Services\hours;
use App\Models\EnglishHour;
use Illuminate\Support\Facades\Auth;

class EnglishHourService
{
    // Listar todos
    public function list($filters = [])
    {
        $query = EnglishHour::query()->where('user_id', Auth::id());

        if (!empty($filters['tipo'])) {
            $query->where('tipo', $filters['tipo']);
        }

        if (!empty($filters['from'])) {
            $query->where('data_estudo', $filters['from']);
        }
        if (!empty($filters['to'])) {
            $query->where('data_estudo', $filters['to']);
        }

        return $query->orderBy('data_estudo', 'desc')->paginate(15);
    }

    // Criar novo registro
    public function create(array $data)
    {
        $data['user_id'] = Auth::id();
        return EnglishHour::create($data);
    }

    //autualizar registro
    public function update(EnglishHour $englishHour, array $data)
{
    return $englishHour->update($data);
}
    // Deletar registro
    public function delete(EnglishHour $englishHour)
    {
        return $englishHour->delete();
    }
    //calcular total de horas
    public function totals()
    {
        $totais = EnglishHour::selectRaw('tipo, SUM(horas) as total')
            ->where('user_id', Auth::id())
            ->groupBy('tipo')
            ->get()
            ->keyBy('tipo');

        return [
            'ouvida'  => (float) ($totais['ouvida']->total ?? 0),
            'lida'    => (float) ($totais['lida']->total ?? 0),
            'escrita' => (float) ($totais['escrita']->total ?? 0),
            'total'   => array_sum([
                (float) ($totais['ouvida']->total ?? 0),
                (float) ($totais['lida']->total ?? 0),
                (float) ($totais['escrita']->total ?? 0),
            ]),
        ];
    }
}