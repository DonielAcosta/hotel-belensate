#!/bin/bash
# ProteoERP
# Script para generar la contabilidad por shell
cd /srv/www/htdocs/proteoerp

#for x in {A..Z}
#do
#    php index.php sincro farmap leeinv inv$x.json
#done

#/bin/bash
#
php index.php sincro kardex calcoinv
