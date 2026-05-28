<?php

namespace App\Controllers\Api;

use App\Models\ReservationModel;
use App\Models\TrajetModel;
use App\Models\UtilisateurModel;
use CodeIgniter\HTTP\ResponseInterface;

class AdminController extends BaseApiController
{
    public function kpis()
    {
        $user = $this->currentUser();
        if ($user === null || (int) ($user['is_admin'] ?? 0) !== 1) {
            return $this->response->setStatusCode(ResponseInterface::HTTP_FORBIDDEN)->setJSON([
                'success' => false,
                'message' => 'Accès administrateur requis.',
            ]);
        }

        $users = new UtilisateurModel();
        $trips = new TrajetModel();
        $reservations = new ReservationModel();

        $totalUsers = $users->countAllResults(false);
        $totalTrips = $trips->countAllResults(false);
        $totalReservations = $reservations->countAllResults(false);
        $totalRevenue = $this->computeEstimatedRevenue();

        return $this->ok([
            'total_users' => $totalUsers,
            'total_trajets' => $totalTrips,
            'total_reservations' => $totalReservations,
            'revenu_estime_fcfa' => $totalRevenue,
        ]);
    }

    private function computeEstimatedRevenue(): float
    {
        $db = db_connect();
        $row = $db->table('reservation r')
            ->select('SUM(r.nb_places_reservees * t.prix_place * 0.15) AS total')
            ->join('trajet t', 't.id_trajet = r.id_trajet')
            ->where('r.statut_reservation', 'confirmee')
            ->get()
            ->getRowArray();

        return (float) ($row['total'] ?? 0);
    }
}
