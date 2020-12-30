%define name   ifanap
%define release     1
%define version     2.2
%define debug_packages  %{nil}
%define debug_package %{nil}

Summary:        GNU wget
License:        GPL
Name:           %{name}
Version:        %{version}
Release:        %{release}
Source0:        %{name}-%{release}.%{version}.tar.gz
Group:          Raad Team
BuildArch:      x86_64
Requires : nginx php php-json php-fpm redis php-gd

%description
The GNU wget program downloads files from the Internet using the command-line.

%prep
rm -rf   ${RPM_BUILD_DIR}/*
rm -rf   ${RPM_BUILD_ROOT}/*

tar xvfz ${RPM_SOURCE_DIR}/%{name}-%{release}.%{version}.tar.gz -C  ${RPM_BUILD_DIR}
mv ${RPM_BUILD_DIR}/%{name}-%{release}.%{version} ${RPM_BUILD_DIR}/%{name}

%setup -q -n %{name}-%{release}.%{version}
%install
cp -r ${RPM_BUILD_DIR}/%{name} ${RPM_BUILD_ROOT}/%{name}

%post
systemctl start nginx
systemctl enable nginx
systemctl restart php-fpm
systemctl enable php-fpm
systemctl start redis
systemctl enable redis

groupadd rad
useradd -G rad mbagheri
chown -R mbagheri ${RPM_BUILD_ROOT}/usr/share/nginx/html/%{name}
mkdir -p /usr/share/nginx/html/%{name}
cp -r /%{name}/. ${RPM_BUILD_ROOT}/usr/share/nginx/html/%{name}
cp %{name}/nginx/{name}.conf ${RPM_BUILD_ROOT}/etc/nginx/conf.d/{name}.conf

chmod -R 755 ${RPM_BUILD_ROOT}/usr/share/nginx/html/%{name}
chmod -R 777 ${RPM_BUILD_ROOT}/usr/share/nginx/html/%{name}/storage
chmod -R 777 ${RPM_BUILD_ROOT}/usr/share/nginx/html/%{name}/bootstrap
systemctl restart nginx

%files
%defattr(-,root,root)
/%{name}
%config /%{name}/nginx/*