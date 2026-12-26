#!/usr/bin/env bash
# Déploie le code local sur le homelab : ./deploy.sh
# Les fichiers de .dockerignore (dont .env.prod.local) ne sont ni envoyés ni supprimés côté serveur.
set -euo pipefail
cd "$(dirname "$0")"

rsync -az --delete --exclude-from=.dockerignore --exclude=.git ./ homelab:ag35/
ssh -t homelab 'cd ~/ag35 && sudo docker compose -f compose.homelab.yml --profile tunnel up -d --build'
# Les images du dépôt utilisées par la base doivent être dans le volume des photos (sans écraser celles envoyées par l'admin)
ssh -t homelab 'cd ~/ag35 && sudo docker compose -f compose.homelab.yml exec app sh -c "cp -rn public/img/*.* public/img/services public/img/services/* public/img/ag35/; chown -R www-data: public/img/ag35"'

echo "Déployé : https://ag35.souleymanediallo.dev"
echo "Entité Doctrine modifiée ? ssh -t homelab 'cd ~/ag35 && sudo docker compose -f compose.homelab.yml exec app php bin/console doctrine:schema:update --dump-sql'"
