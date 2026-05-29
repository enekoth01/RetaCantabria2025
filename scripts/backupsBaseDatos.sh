#!/bin/bash


fecha=$(date +"%d-%m-%Y")
mysqldump -h mydb-instance.csesvlynpy4n.us-east-1.rds.amazonaws.com -u admin -pgrupo1reto academia > /backups/respaldo$fecha.sql 2>/dev/null
