<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CaisseEntree;
use App\Models\CaisseSortie;
use App\Models\CaisseCloture;
use App\Models\CaisseAuditLog;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class CaisseController extends Controller
{
    /**
     * Afficher la page principale de la caisse
     */
    public function index()
    {
        return view('caisse.caisse');
    }

    /**
     * Obtenir toutes les entrées
     */
    public function getEntrees(Request $request)
    {
        $query = CaisseEntree::query();

        // Filtres
        if ($request->has('date_debut')) {
            $query->where('date', '>=', $request->date_debut);
        }
        if ($request->has('date_fin')) {
            $query->where('date', '<=', $request->date_fin);
        }

        $entrees = $query->orderBy('date', 'desc')->get();

        return response()->json($entrees);
    }

    /**
     * Créer ou modifier une entrée
     */
    public function saveEntree(Request $request)
    {
        $validated = $request->validate([
            'id' => 'nullable|integer',
            'date' => 'required|date',
            'ref' => 'required|string',
            'nom' => 'required|string',
            'prenoms' => 'required|string',
            'nature' => 'required|string',
            'montant' => 'required|numeric|min:0',
            'mode_paiement' => 'required|string',
            'is_document' => 'boolean',
            'tiers_nom' => 'nullable|string',
            'montant_verse_tiers' => 'nullable|numeric|min:0',
            'marge' => 'nullable|numeric'
        ]);

        $validated['created_by'] = Auth::user()->name;

        if ($request->id) {
            // Modification - Vérifier la permission edit_caisse_entree
            if (!Auth::user()->can('edit_caisse_entree')) {
                return response()->json(['success' => false, 'message' => 'Permission refusée'], 403);
            }

            $entree = CaisseEntree::findOrFail($request->id);

            // Vérifier que l'utilisateur peut modifier cette entrée
            if (Auth::user()->name !== $entree->created_by && !Auth::user()->hasRole('Super Admin')) {
                return response()->json(['success' => false, 'message' => 'Vous ne pouvez modifier que vos propres entrées'], 403);
            }

            $entree->update($validated);
            $action = 'UPDATE_ENTREE';
            $message = 'Entrée modifiée avec succès';
        } else {
            // Création - Vérifier la permission create_caisse_entree
            if (!Auth::user()->can('create_caisse_entree')) {
                return response()->json(['success' => false, 'message' => 'Permission refusée'], 403);
            }

            $entree = CaisseEntree::create($validated);
            $action = 'ADD_ENTREE';
            $message = 'Entrée ajoutée avec succès';
        }

        // Log audit
        $this->logAudit($action, "Entrée {$entree->ref}");

        return response()->json([
            'success' => true,
            'message' => $message,
            'data' => $entree
        ]);
    }

    /**
     * Supprimer une entrée
     */
    public function deleteEntree($id)
    {
        $entree = CaisseEntree::findOrFail($id);

        // Vérifier que l'utilisateur peut supprimer
        if (Auth::user()->name !== $entree->created_by && !Auth::user()->hasRole('Super Admin')) {
            return response()->json(['success' => false, 'message' => 'Non autorisé'], 403);
        }

        $ref = $entree->ref;
        $entree->delete();

        $this->logAudit('DELETE_ENTREE', "Entrée {$ref} supprimée");

        return response()->json(['success' => true, 'message' => 'Entrée supprimée']);
    }

    /**
     * Obtenir toutes les sorties
     */
    public function getSorties(Request $request)
    {
        $query = CaisseSortie::query();

        // Filtres
        if ($request->has('date_debut')) {
            $query->where('date', '>=', $request->date_debut);
        }
        if ($request->has('date_fin')) {
            $query->where('date', '<=', $request->date_fin);
        }

        $sorties = $query->orderBy('date', 'desc')->get();

        return response()->json($sorties);
    }

    /**
     * Créer ou modifier une sortie
     */
    public function saveSortie(Request $request)
    {
        $validated = $request->validate([
            'id' => 'nullable|integer',
            'date' => 'required|date',
            'ref' => 'required|string',
            'nature' => 'required|string',
            'fournisseur' => 'required|string',
            'montant' => 'required|numeric|min:0'
        ]);

        $validated['created_by'] = Auth::user()->name;

        if ($request->id) {
            // Modification - Vérifier la permission edit_caisse_sortie
            if (!Auth::user()->can('edit_caisse_sortie')) {
                return response()->json(['success' => false, 'message' => 'Permission refusée'], 403);
            }

            $sortie = CaisseSortie::findOrFail($request->id);

            // Vérifier que l'utilisateur peut modifier cette sortie
            if (Auth::user()->name !== $sortie->created_by && !Auth::user()->hasRole('Super Admin')) {
                return response()->json(['success' => false, 'message' => 'Vous ne pouvez modifier que vos propres sorties'], 403);
            }

            $sortie->update($validated);
            $action = 'UPDATE_SORTIE';
            $message = 'Sortie modifiée avec succès';
        } else {
            // Création - Vérifier la permission create_caisse_sortie
            if (!Auth::user()->can('create_caisse_sortie')) {
                return response()->json(['success' => false, 'message' => 'Permission refusée'], 403);
            }

            $sortie = CaisseSortie::create($validated);
            $action = 'ADD_SORTIE';
            $message = 'Sortie ajoutée avec succès';
        }

        // Log audit
        $this->logAudit($action, "Sortie {$sortie->ref}");

        return response()->json([
            'success' => true,
            'message' => $message,
            'data' => $sortie
        ]);
    }

    /**
     * Supprimer une sortie
     */
    public function deleteSortie($id)
    {
        $sortie = CaisseSortie::findOrFail($id);

        // Vérifier que l'utilisateur peut supprimer
        if (Auth::user()->name !== $sortie->created_by && !Auth::user()->hasRole('Super Admin')) {
            return response()->json(['success' => false, 'message' => 'Non autorisé'], 403);
        }

        $ref = $sortie->ref;
        $sortie->delete();

        $this->logAudit('DELETE_SORTIE', "Sortie {$ref} supprimée");

        return response()->json(['success' => true, 'message' => 'Sortie supprimée']);
    }

    /**
     * Obtenir les statistiques du dashboard
     */
    public function getDashboardStats(Request $request)
    {
        $dateDebut = $request->input('date_debut', Carbon::now()->startOfMonth()->toDateString());
        $dateFin = $request->input('date_fin', Carbon::now()->toDateString());

        $totalEntrees = CaisseEntree::whereBetween('date', [$dateDebut, $dateFin])->sum('montant');
        $totalSorties = CaisseSortie::whereBetween('date', [$dateDebut, $dateFin])->sum('montant');
        $nbEntrees = CaisseEntree::whereBetween('date', [$dateDebut, $dateFin])->count();
        $nbSorties = CaisseSortie::whereBetween('date', [$dateDebut, $dateFin])->count();
        $solde = $totalEntrees - $totalSorties;

        return response()->json([
            'totalEntrees' => $totalEntrees,
            'totalSorties' => $totalSorties,
            'nbEntrees' => $nbEntrees,
            'nbSorties' => $nbSorties,
            'solde' => $solde
        ]);
    }

    /**
     * Créer une clôture de caisse
     */
    public function createCloture(Request $request)
    {
        $validated = $request->validate([
            'date_cloture' => 'required|date',
            'notes' => 'nullable|string'
        ]);

        $dateCloture = $validated['date_cloture'];

        // Calculer les totaux
        $totalEntrees = CaisseEntree::where('date', '<=', $dateCloture)->sum('montant');
        $totalSorties = CaisseSortie::where('date', '<=', $dateCloture)->sum('montant');
        $nbEntrees = CaisseEntree::where('date', '<=', $dateCloture)->count();
        $nbSorties = CaisseSortie::where('date', '<=', $dateCloture)->count();

        $cloture = CaisseCloture::create([
            'date_cloture' => $dateCloture,
            'total_entrees' => $totalEntrees,
            'total_sorties' => $totalSorties,
            'solde' => $totalEntrees - $totalSorties,
            'nb_entrees' => $nbEntrees,
            'nb_sorties' => $nbSorties,
            'notes' => $validated['notes'] ?? null,
            'created_by' => Auth::user()->name
        ]);

        $this->logAudit('CLOTURE', "Clôture créée pour {$dateCloture}");

        return response()->json([
            'success' => true,
            'message' => 'Clôture créée avec succès',
            'data' => $cloture
        ]);
    }

    /**
     * Obtenir les clôtures
     */
    public function getClotures()
    {
        $clotures = CaisseCloture::orderBy('date_cloture', 'desc')->get();
        return response()->json($clotures);
    }

    /**
     * Obtenir les logs d'audit
     */
    public function getAuditLogs(Request $request)
    {
        $query = CaisseAuditLog::query();

        if ($request->has('limit')) {
            $query->limit($request->limit);
        }

        $logs = $query->orderBy('timestamp', 'desc')->get();

        return response()->json($logs);
    }

    /**
     * Logger une action dans l'audit
     */
    protected function logAudit($action, $details = null)
    {
        CaisseAuditLog::create([
            'timestamp' => now(),
            'user' => Auth::user()->name,
            'action' => $action,
            'details' => $details
        ]);
    }

    /**
     * Exporter les données
     */
    public function export(Request $request, $format = 'json')
    {
        $dateDebut = $request->input('date_debut');
        $dateFin = $request->input('date_fin');

        $data = [
            'entrees' => CaisseEntree::whereBetween('date', [$dateDebut, $dateFin])->get(),
            'sorties' => CaisseSortie::whereBetween('date', [$dateDebut, $dateFin])->get()
        ];

        if ($format === 'json') {
            return response()->json($data);
        }

        // Ajouter d'autres formats d'export si nécessaire (Excel, PDF, etc.)

        return response()->json($data);
    }
}
