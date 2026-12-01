<?php

namespace App\Chat\Tools;

use App\Chat\ChatTool;
use App\Models\Proyecto;
use App\Models\Categoria;
use App\Models\Documento;
use App\Http\Controllers\OrganizeController;
use App\Services\ClaudeService;
use Illuminate\Support\Facades\Auth;

class OrganizeFiles implements ChatTool
{
    public function definition(): array
    {
        return [
            'name' => 'organize_files',
            'description' => 'Organizza automaticamente i documenti che sono in "Senza Categoria" analizzandoli con AI e spostandoli nelle categorie corrette (esistenti o nuove). Usa questo tool quando l\'utente chiede di organizzare, riordinare, classificare o spostare i file senza categoria.',
            'input_schema' => [
                'type' => 'object',
                'properties' => [
                    'proyecto_id' => [
                        'type' => 'integer',
                        'description' => 'ID del progetto da organizzare. Se non specificato, usa il progetto attivo.',
                    ],
                ],
                'required' => [],
            ],
        ];
    }

    public function execute(array $input, $user): array
    {
        $proyectoId = $input['proyecto_id'] ?? null;

        if (!$proyectoId) {
            return [
                'success' => false,
                'message' => 'Nessun progetto specificato. Apri un progetto prima o indica quale progetto organizzare.',
            ];
        }

        $proyecto = Proyecto::find($proyectoId);
        if (!$proyecto || $proyecto->user_id !== $user->id) {
            return ['success' => false, 'message' => 'Progetto non trovato o non autorizzato.'];
        }

        $senzaCategoria = Categoria::where('proyecto_id', $proyecto->id)
            ->where('nombre', 'Senza Categoria')
            ->first();

        if (!$senzaCategoria) {
            return [
                'success' => true,
                'message' => 'Non ci sono documenti da organizzare — la categoria "Senza Categoria" non esiste in questo progetto.',
                'organized' => 0,
            ];
        }

        $count = Documento::where('categoria_id', $senzaCategoria->id)->count();
        if ($count === 0) {
            return [
                'success' => true,
                'message' => 'La categoria "Senza Categoria" e vuota, tutti i documenti sono gia organizzati!',
                'organized' => 0,
            ];
        }

        $controller = new OrganizeController(app(ClaudeService::class));
        $request = new \Illuminate\Http\Request();
        $request->setUserResolver(fn() => $user);
        Auth::setUser($user);

        $response = $controller->organize($request, $proyecto);
        $data = json_decode($response->getContent(), true);

        if (!empty($data['organized']) && $data['organized'] > 0) {
            $data['frontend_action'] = 'files_organized';
            $data['frontend_payload'] = ['proyecto_id' => $proyectoId];
        }

        return $data;
    }
}
