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
for i in $(seq  21090000  21099999); do  
    if [ ! -e "./uploads/farmap/guias/guia$i.txt" ]; then
	echo "File does not exist guia$i.txt"
    else 
	php index.php sincro farmap leeguia guia$i.txt
    fi 
done