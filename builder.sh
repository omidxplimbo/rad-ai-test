#!/usr/bin/env bash
release=1
version=2.2
name="ifanap"
jenkinsJob="avand"
fileName="$name-$release.$version"

git clone http://saeedrnjbr:Rnjbr0328@172.16.110.15/Fanapium/spod_fanapium.git
git clone http://saeedrnjbr:Rnjbr0328@172.16.110.15/Fanapium/spod_uikit.git
git clone http://saeedrnjbr:Rnjbr0328@172.16.110.15/Fanapium/spod_cms_services.git
rm -rf composer.lock
rm -rf package-lock.json

composer install
if [ ! -f .env ]; then
	cp .env.example .env
fi
chmod 777 -R bootstrap storage
php artisan optimize && php artisan key:generate
npm run uikit
npm install
grunt build --target=avand
grunt build --target=admin

cd laradock_ifanap
docker-compose down
docker-compose up -d nginx mysql && cd ../

rpmdev-setuptree
cp ifanap.spec /root/rpmbuild/SPECS

cd ../
mv "${jenkinsJob}" "${fileName}"
tar --exclude="./${fileName}/laradock_ifanap/*" --exclude="./${fileName}/node_modules/*" --exclude="./${fileName}.tar.gz" --exclude="./${fileName}/.git" --exclude="./${fileName}/.idea" --exclude="./${fileName}/spod_cms_services/.git" --exclude="./${fileName}/spod_uikit/.git" -zcvf "${fileName}".tar.gz ./"${fileName}"
cp "${fileName}".tar.gz  /root/rpmbuild/SOURCES
mv "${fileName}" "${jenkinsJob}"
rpmbuild -ba /root/rpmbuild/SPECS/ifanap.spec