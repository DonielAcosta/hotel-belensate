#!/bin/bash
#

zypper --non-interactive in php8-bcmath
zypper --non-interactive in php8-devel
zypper --non-interactive in php8-ftp
zypper --non-interactive in php8-mbstring
zypper --non-interactive in php8-mcrypt
zypper --non-interactive in php8-pcntl
zypper --non-interactive in php8-posix
zypper --non-interactive in php8-shmop
zypper --non-interactive in php8-snmp
zypper --non-interactive in php8-soap
zypper --non-interactive in php8-sockets
zypper --non-interactive in php8-sysvmsg
zypper --non-interactive in php8-sysvsem
zypper --non-interactive in php8-sysvshm
zypper --non-interactive in php8-tidy
zypper --non-interactive in php8-zip
zypper --non-interactive in php8-zlib
zypper --non-interactive in php8-calendar

#PARA CORRER svn EN LOS SERVIDORES
zypper --non-interactive in subversion-devel
zypper --non-interactive in php8-pear
zypper --non-interactive in php8-curl
zypper --non-interactive in php8-gd

zypper --non-interactive in php8-imagick

#pecl install svn
#echo "extension=svn.so" > /etc/php5/conf.d/svn.ini
#rcapache2 restart

# correos
zypper --non-interactive in php8-pear-Mail
zypper --non-interactive in php8-pear-Mail_Mime
zypper --non-interactive in php8-pear-Net_SMTP

exit
cd /tmp
svn -r 339129 checkout http://svn.php.net/repository/pecl/svn/trunk svn
cd svn
phpize
./configure
make
make install
echo "extension=svn.so" > /etc/php8
/conf.d/svn.ini
rcapache2 restart

