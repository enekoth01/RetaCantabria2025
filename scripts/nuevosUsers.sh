#!/bin/bash
 
useradd -m -s /bin/bash $1
passwd $1
 
mkdir -p /home/$1/.ssh/
chown -R $1:$1 /home/$1/.ssh/
touch /home/$1/.ssh/authorized_keys
chown $1:$1 /home/$1/.ssh/authorized_keys
 
ssh-keygen -t rsa -b 4096 -C "$1@Grupo1" -f /home/$1/.ssh/id_rsa -N ""
 
 
cat /home/$1/.ssh/id_rsa.pub >> /home/$1/.ssh/authorized_keys
 
 
if [ $? != 0 ];then
echo "[!] Fallo al copiar la clave publica a authorized_keys, muevala a mano"
fi
 
chmod 700 /home/$1/.ssh
chmod 600 /home/$1/.ssh/authorized_keys
 
chown $1:$1 /home/$1/.ssh/id_rsa
chmod 600 /home/$1/.ssh/id_rsa