# Provalia — calcul des frais de livraison (S3-EVAL, partie A)

La méthode `Livraison::calc()` est appelée par le panier et par le back-office.
Elle fonctionne, mais plus personne n'ose la modifier.

## Règles métier

| Règle | Détail |
|---|---|
| Tarif au poids | 4,90 € jusqu'à 2 kg ; puis 0,80 € par kg de 2 à 10 kg ; puis 0,50 € par kg au-delà de 10 kg |
| Destination | `metropole` ; `corse` et `outremer` : frais majorés de 50 % |
| Client professionnel (`pro`) | 10 % de remise sur les frais (hors express) |
| Express | supplément de 9,90 € |
| Livraison offerte | dès 100 € de commande pour un particulier, dès 500 € pour un pro ; l'express reste payant (9,90 €) |
| Poids | un poids nul ou négatif est refusé (`InvalidArgumentException`) |

Paramètres de `calc()` : poids (kg), destination, type de client (`particulier` ou `pro`), montant de la commande (€), express (booléen).

## Commandes

```bash
php tests/run.php   # 10 tests, 0 échec attendu
```

## Contraintes

1. Le **nom** de la méthode `calc()`, l'**ordre** et le **nombre** de ses paramètres ne changent pas. Vous pouvez renommer les paramètres et ajouter des types.
2. `tests/LivraisonTest.php` **ne doit pas être modifié**.
3. Les tests restent au vert **à chaque commit**.
