#!/bin/bash
#

cd /tmp
svn -r 339129 checkout http://svn.php.net/repository/pecl/svn/trunk svn
cd svn
phpize
./configure
make
make install
echo "extension=svn.so" > /etc/php7/conf.d/svn.ini
rcapache2 restart

