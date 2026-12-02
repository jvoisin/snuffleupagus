Download
========

Arch Linux
----------

Thanks to `kpcyrd <https://github.com/kpcyrd>`__, Snuffleupagus is
`available <https://www.archlinux.org/packages/community/x86_64/php-snuffleupagus/>`__
in Archlinux' community repository.

We're also providing a `PKGBUILD <https://github.com/jvoisin/snuffleupagus/blob/master/PKGBUILD>`__
if you want to build the package yourself.

CloudLinux
----------

Snuffleupagus is packaged there `since 2019 <https://www.cloudlinux.com/cloudlinux-os-blog/entry/alt-php-updated-1-98>`__:
you can ``yum install alt-php*-snuffleupagus`` it.


Debian and Ubuntu
-----------------

Snuffleupagus is `packaged in Debian <https://packages.debian.org/sid/php-snuffleupagus>`__,
you can ``apt install php-snuffleupagus`` it.


Ubuntu
------

Snuffleupagus is `packaged in Ubuntu <https://launchpad.net/ubuntu/+source/snuffleupagus>`__,
you can ``apt install php-snuffleupagus`` it.

Fedora
------

Thanks to `Rémo Collet <https://twitter.com/RemiCollet>`__, Snuffleupagus is
`packaged <https://pkgs.org/download/php-snuffleupagus>`__ in Fedora!

FreeBSD
-------

Thanks to `Franco Fichtner <https://twitter.com/fitchitis>`__, Snuffleupagus is
`packaged <https://www.freshports.org/security/snuffleupagus/>`__ in FreeBSD!

OpenBSD
-------

The required dependencies can be installed via ``doas pkg_add git php autoconf gmake``.
Note that ``gmake`` is required, as PHP's build system generates Makefiles 
with GNU idioms.

Source code
-----------

We're currently using *github* as public code repository.

::

  git clone https://github.com/jvoisin/snuffleupagus
