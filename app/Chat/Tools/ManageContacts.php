<?php
namespace App\Chat\Tools;

use App\Chat\ChatTool;
use App\Models\Contact;

class ManageContacts implements ChatTool
{
    public function definition(): array
    {
        return [
            'name' => 'manage_contacts',
            'description' => "Gestisci la rubrica dei contatti. Usa per aggiungere, cercare, elencare o eliminare contatti. Usa quando l'utente dice 'aggiungi contatto', 'salva numero', 'chi e nella rubrica', 'cerca contatto', ecc.",
            'input_schema' => [
                'type' => 'object',
                'properties' => [
                    'action' => [
                        'type' => 'string',
                        'enum' => ['add', 'search', 'list', 'delete'],
                        'description' => 'Azione: add (aggiungi), search (cerca), list (elenca tutti), delete (elimina)',
                    ],
                    'nome' => ['type' => 'string', 'description' => 'Nome del contatto'],
                    'cognome' => ['type' => 'string', 'description' => 'Cognome del contatto'],
                    'telefono' => ['type' => 'string', 'description' => 'Numero di telefono con prefisso (es: +393331234567)'],
                    'email' => ['type' => 'string', 'description' => 'Email del contatto'],
                    'azienda' => ['type' => 'string', 'description' => 'Azienda del contatto'],
                    'contact_id' => ['type' => 'integer', 'description' => 'ID del contatto (per delete)'],
                ],
                'required' => ['action'],
            ],
        ];
    }

    public function execute(array $input, $user): array
    {
        $action = $input['action'] ?? 'list';

        switch ($action) {
            case 'add':
                if (empty($input['nome'])) {
                    return ['tool_result' => 'Serve almeno il nome del contatto.'];
                }
                $contact = Contact::create([
                    'user_id' => $user->id,
                    'nome' => $input['nome'],
                    'cognome' => $input['cognome'] ?? null,
                    'telefono' => $input['telefono'] ?? null,
                    'email' => $input['email'] ?? null,
                    'azienda' => $input['azienda'] ?? null,
                ]);
                $name = $contact->fullName();
                $phone = $contact->telefono ? " ({$contact->telefono})" : '';
                return ['tool_result' => "Contatto '{$name}'{$phone} aggiunto alla rubrica."];

            case 'search':
                $query = $input['nome'] ?? $input['cognome'] ?? '';
                if (empty($query)) return ['tool_result' => 'Specifica un nome da cercare.'];

                $contact = Contact::findByName($user->id, $query);
                if ($contact) {
                    return ['tool_result' => json_encode([
                        'trovato' => true,
                        'nome' => $contact->fullName(),
                        'telefono' => $contact->telefono,
                        'email' => $contact->email,
                        'azienda' => $contact->azienda,
                    ])];
                }
                return ['tool_result' => "Nessun contatto trovato con il nome '{$query}'."];

            case 'list':
                $contacts = Contact::where('user_id', $user->id)->orderBy('nome')->get();
                if ($contacts->isEmpty()) {
                    return ['tool_result' => 'La rubrica e vuota. Aggiungi contatti con "aggiungi contatto [nome] [telefono]".'];
                }
                $list = $contacts->map(fn($c) => [
                    'id' => $c->id,
                    'nome' => $c->fullName(),
                    'telefono' => $c->telefono,
                    'email' => $c->email,
                    'azienda' => $c->azienda,
                ])->toArray();
                return ['tool_result' => json_encode(['contatti' => $list, 'totale' => count($list)])];

            case 'delete':
                $id = $input['contact_id'] ?? null;
                if (!$id) {
                    $name = $input['nome'] ?? '';
                    if ($name) {
                        $contact = Contact::findByName($user->id, $name);
                        if ($contact) { $contact->delete(); return ['tool_result' => "Contatto '{$contact->fullName()}' eliminato."]; }
                    }
                    return ['tool_result' => 'Contatto non trovato.'];
                }
                $contact = Contact::where('id', $id)->where('user_id', $user->id)->first();
                if ($contact) { $contact->delete(); return ['tool_result' => "Contatto '{$contact->fullName()}' eliminato."]; }
                return ['tool_result' => 'Contatto non trovato.'];

            default:
                return ['tool_result' => 'Azione non valida.'];
        }
    }
}
