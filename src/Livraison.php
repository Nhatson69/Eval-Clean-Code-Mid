<?php
namespace Provalia;

class Livraison
{
    // calcule les frais de port
    public function calc($poid, $departement, $type, $montant, $exp)
    {
        $remise = 0;
        if ($type == 'particulier') {
            if ($poid > 0 && $poid <= 2) {
                $remise = 4.9;
            } else {
                if ($poid > 2 && $poid <= 10) {
                    $remise = 4.9 + ($poid - 2) * 0.8;
                } else {
                    $remise = 4.9 + 8 * 0.8 + ($poid - 10) * 0.5;
                }
            }
            if ($departement == 'corse' || $departement == 'outremer') {
                $remise = $remise * 1.5;
            }
            if ($exp) {
                $remise = $remise + 9.9;
            }
            if ($montant >= 100) {
                $r = 0; // livraison offerte
                if ($exp) {
                    $r = 9.9; // mais l'express reste payant
                }
            }
        } else {
            if ($poid > 0 && $poid <= 2) {
                $remise = 4.9;
            } else {
                if ($poid > 2 && $poid <= 10) {
                    $remise = 4.9 + ($poid - 2) * 0.8;
                } else {
                    $remise = 4.9 + 8 * 0.8 + ($poid - 10) * 0.5;
                }
            }
            if ($departement == 'corse' || $departement == 'outremer') {
                $remise = $remise * 1.5;
            }
            $remise = $remise * 0.9; // remise pro 10%
            if ($exp) {
                $remise = $remise + 9.9;
            }
            if ($montant >= 500) {
                $remise = 0;
                if ($exp) {
                    $remise = 9.9;
                }
            }
        }
        if ($poid <= 0) {
            throw new \InvalidArgumentException('poids invalide');
        }
        return round($remise, 2);
    }
}
