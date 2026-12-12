#!/bin/bash
#

zypper --non-interactive in php7-bcmath
zypper --non-interactive in php7-devel
zypper --non-interactive in php7-ftp
zypper --non-interactive in php7-mbstring
zypper --non-interactive in php7-mcrypt
zypper --non-interactive in php7-pcntl
zypper --non-interactive in php7-posix
zypper --non-interactive in php7-shmop
zypper --non-interactive in php7-snmp
zypper --non-interactive in php7-soap
zypper --non-interactive in php7-sockets
zypper --non-interactive in php7-sysvmsg
zypper --non-interactive in php7-sysvsem
zypper --non-interactive in php7-sysvshm
zypper --non-interactive in php7-tidy
zypper --non-interactive in php7-zip
zypper --non-interactive in php7-zlib
zypper --non-interactive in php7-calendar

#PARA CORRER svn EN LOS SERVIDORES
zypper --non-interactive in subversion-devel
zypper --non-interactive in php7-pear
zypper --non-interactive in php7-curl
zypper --non-interactive in php7-gd

zypper --non-interactive in php7-imagick

#pecl install svn
#echo "extension=svn.so" > /etc/php5/conf.d/svn.ini
#rcapache2 restart

# correos
zypper --non-interactive in php7-pear-Mail
zypper --non-interactive in php7-pear-Mail_Mime
zypper --non-interactive in php7-pear-Net_SMTP

exit
cd /tmp
svn -r 339129 checkout http://svn.php.net/repository/pecl/svn/trunk svn
cd svn
phpize
./configure
make
make install
echo "extension=svn.so" > /etc/php7/conf.d/svn.ini
rcapache2 restart

