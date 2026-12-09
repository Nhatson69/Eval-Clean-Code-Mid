<?php
namespace Provalia;

class Livraison
{
    // calcule les frais de port
    public function calc($p, $d, $t, $c, $exp)
    {
        $r = 0;
        if ($t == 'particulier') {
            if ($p > 0 && $p <= 2) {
                $r = 4.9;
            } else {
                if ($p > 2 && $p <= 10) {
                    $r = 4.9 + ($p - 2) * 0.8;
                } else {
                    $r = 4.9 + 8 * 0.8 + ($p - 10) * 0.5;
                }
            }
            if ($d == 'corse' || $d == 'outremer') {
                $r = $r * 1.5;
            }
            if ($exp) {
                $r = $r + 9.9;
            }
            if ($c >= 100) {
                $r = 0; // livraison offerte
                if ($exp) {
                    $r = 9.9; // mais l'express reste payant
                }
            }
        } else {
            if ($p > 0 && $p <= 2) {
                $r = 4.9;
            } else {
                if ($p > 2 && $p <= 10) {
                    $r = 4.9 + ($p - 2) * 0.8;
                } else {
                    $r = 4.9 + 8 * 0.8 + ($p - 10) * 0.5;
                }
            }
            if ($d == 'corse' || $d == 'outremer') {
                $r = $r * 1.5;
            }
            $r = $r * 0.9; // remise pro 10%
            if ($exp) {
                $r = $r + 9.9;
            }
            if ($c >= 500) {
                $r = 0;
                if ($exp) {
                    $r = 9.9;
                }
            }
        }
        if ($p <= 0) {
            throw new \InvalidArgumentException('poids invalide');
        }
        return round($r, 2);
    }
}
