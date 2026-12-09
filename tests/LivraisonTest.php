<?php
// Tests de caractérisation des frais de livraison. NE PAS MODIFIER CE FICHIER.

use Provalia\Livraison;

function frais(float $poids, string $destination, string $type, float $montant, bool $express): float
{
    return (new Livraison())->calc($poids, $destination, $type, $montant, $express);
}

function test_particulier_tarif_de_base_jusqu_a_2_kg(): void
{
    egal(4.9, frais(1, 'metropole', 'particulier', 50, false));
    egal(4.9, frais(2, 'metropole', 'particulier', 50, false));
}

function test_particulier_0_80_par_kg_de_2_a_10_kg(): void
{
    egal(5.3, frais(2.5, 'metropole', 'particulier', 50, false));
    egal(11.3, frais(10, 'metropole', 'particulier', 50, false));
}

function test_particulier_0_50_par_kg_au_dela_de_10_kg(): void
{
    egal(12.3, frais(12, 'metropole', 'particulier', 50, false));
}

function test_majoration_de_50_pourcent_corse_et_outre_mer(): void
{
    egal(10.95, frais(5, 'corse', 'particulier', 50, false));
    egal(10.95, frais(5, 'outremer', 'particulier', 50, false));
}

function test_supplement_express(): void
{
    egal(17.2, frais(5, 'metropole', 'particulier', 50, true));
}

function test_particulier_livraison_offerte_des_100_euros_sauf_express(): void
{
    egal(0.0, frais(5, 'metropole', 'particulier', 100, false));
    egal(9.9, frais(5, 'outremer', 'particulier', 150, true));
}

function test_pro_remise_de_10_pourcent(): void
{
    egal(6.57, frais(5, 'metropole', 'pro', 200, false));
    egal(11.07, frais(12, 'metropole', 'pro', 499.99, false));
}

function test_pro_express_ajoute_apres_la_remise(): void
{
    egal(14.31, frais(1, 'metropole', 'pro', 50, true));
    egal(19.76, frais(5, 'outremer', 'pro', 200, true));
}

function test_pro_livraison_offerte_des_500_euros_sauf_express(): void
{
    egal(0.0, frais(5, 'metropole', 'pro', 500, false));
    egal(9.9, frais(5, 'metropole', 'pro', 600, true));
}

function test_poids_nul_ou_negatif_refuse(): void
{
    leve(InvalidArgumentException::class, fn() => frais(0, 'metropole', 'particulier', 50, false));
    leve(InvalidArgumentException::class, fn() => frais(-1, 'metropole', 'pro', 50, false));
}
