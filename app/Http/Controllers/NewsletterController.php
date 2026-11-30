<?php

namespace App\Http\Controllers;

use App\Models\Newsletter;
use Illuminate\Http\Request;

class NewsletterController extends Controller
{
    /**
     * Afficher la liste des abonnés (admin)
     */
    public function index()
    {
        $newsletters = Newsletter::latest()->paginate(20);
        
        return view('admin.newsletters.index', compact('newsletters'));
    }

    /**
     * Stocker un nouvel abonné
     */
public function store(Request $request)
{
    $request->validate([
        'email' => 'required|email|unique:newsletters,email',
    ], [
        'email.required' => 'L\'adresse email est requise.',
        'email.email' => 'L\'adresse email n\'est pas valide.',
        'email.unique' => 'Cette adresse email est déjà inscrite.',
    ]);

    Newsletter::create([
        'email' => $request->email,
    ]);

    return redirect()
        ->back()
        ->with('success_newsletter', 'Merci pour votre abonnement !')
        ->withFragment('newsletter'); // 👈 reste sur la section
}


    /**
     * Supprimer un abonné
     */
    public function destroy(Newsletter $newsletter)
    {
        $newsletter->delete();

        return back()->with('success', 'Abonné supprimé avec succès.');
    }

    /**
     * Exporter les abonnés en CSV
     */
    public function export()
    {
        $newsletters = Newsletter::all();

        $filename = 'newsletters_' . now()->format('Y-m-d_His') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function() use ($newsletters) {
            $file = fopen('php://output', 'w');
            
            // En-têtes CSV
            fputcsv($file, ['Email', 'Date d\'inscription']);

            // Données
            foreach ($newsletters as $newsletter) {
                fputcsv($file, [
                    $newsletter->email,
                    $newsletter->created_at->format('d/m/Y H:i'),
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
