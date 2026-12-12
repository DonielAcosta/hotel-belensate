#!/bin/bash
#scrip para traslado de data para la consulta movil de los clientes de Materiales los Andes
#Barinas
mysqldump -h barinas.matloca.com -u exterdata -pFtpDD4hf-JPP -P 13306 datasis sinv > sinvmlabconsulta.sql
mysql -D consultabarinas < sinvmlabconsulta.sql
#Merida
mysqldump -h 192.168.0.99 -u datasis -P 3306 matloca sinv > sinvmlamconsulta.sql
mysql -D consultamerida < sinvmlamconsulta.sql
#Vigia
mysqldump -h elvigia.matloca.com -u exterdata -p9*tTgMtt15 -P 3306 datasis sinv > sinvmlavconsulta.sql
mysql -D consultavigia < sinvmlavconsulta.sql
