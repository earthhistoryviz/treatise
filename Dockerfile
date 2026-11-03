FROM mattrayner/lamp:latest-2204-php8.5

USER root

# Cleanup
RUN rm -rf build 

# Install necessary system tools and libraries for Ubuntu 22.04
RUN mkdir -p /var/lib/apt/lists/partial && \
    apt-get update && \
    apt-get install -y --no-install-recommends \
    python3 python3-pip python3-dev build-essential gmt gmt-dcw gmt-gshhg ghostscript cmake \
    libnetcdf-dev libnetcdff-dev curl wget \
    libssl-dev default-libmysqlclient-dev libpcre3 libpcre3-dev libxml2 libxml2-dev \
    libdap-dev libxerces-c-dev \
    graphicsmagick python3-sphinx ffmpeg software-properties-common && \
    pip3 install --upgrade pip setuptools wheel && \
    pip3 install mammoth && \
    apt-get clean && \
    rm -rf /var/lib/apt/lists/*

# Install GDAL (standard Ubuntu 22.04 packages)
RUN apt-get update && \
    apt-get install -y --no-install-recommends \
    gdal-bin libgdal-dev gdal-data python3-gdal && \
    apt-get clean && \
    rm -rf /var/lib/apt/lists/*

# Install GMT from source
RUN wget https://github.com/GenericMappingTools/gmt/releases/download/6.1.1/gmt-6.1.1-src.tar.gz && \
    tar -xvzf gmt-6.1.1-src.tar.gz && \
    mkdir gmt-6.1.1/build && \
    apt-get update && apt-get install -y build-essential && \
    cd gmt-6.1.1/build && cmake .. && cmake --build . && cmake --build . --target install && \
    cd / && rm -rf gmt-6.1.1*

# Set path for PyGmt
ENV GMT_LIBRARY_PATH=/usr/local/lib

# Install PyGMT, PyGplates, and Python scientific dependencies
RUN pip3 install numpy Cython netCDF4 cftime pygmt pygplates matplotlib mysql-connector-python openpyxl

# Set matplotlib config directory to a writable location
ENV MPLCONFIGDIR=/tmp/matplotlib

# Configure Apache to listen on port 80 as non-root user lamp
RUN setcap 'cap_net_bind_service=+ep' /usr/sbin/apache2 && \
    sed -i 's/Listen 8080/Listen 80/' /etc/apache2/ports.conf && \
    sed -i 's/<VirtualHost \*:8080>/<VirtualHost \*:80>/' /etc/apache2/sites-available/docker-lamp.conf

# Add /app to PHP include path and increase upload/execution limits
RUN echo 'include_path = ".:/app"' > /opt/php/etc/conf.d/99-include-path.ini && \
    printf 'upload_max_filesize = 64M\npost_max_size = 64M\nmax_execution_time = 600\nmemory_limit = 512M\n' > /opt/php/etc/conf.d/90-treatise-limits.ini

# Optimize MySQL memory usage (disable performance_schema and cap buffer pool to 32M)
RUN sed -i '/innodb-use-native-aio/a performance_schema = 0\ninnodb_buffer_pool_size = 32M' /run.sh

# Unlock root MySQL account with empty password and create myDB for backward compatibility
RUN sed -i "s/ALTER USER 'root'@'localhost' ACCOUNT LOCK;/ALTER USER 'root'@'localhost' IDENTIFIED BY '' ACCOUNT UNLOCK; GRANT ALL PRIVILEGES ON *.* TO 'root'@'localhost' WITH GRANT OPTION; CREATE DATABASE IF NOT EXISTS myDB;/g" /usr/local/bin/mysql-init

# Configure GMT permissions
RUN mkdir /.gmt && chown -R lamp:lamp /.gmt

# Enable .htaccess Overrides
RUN sed -i '/<Directory \/var\/www\/>/,/<\/Directory>/ s/AllowOverride None/AllowOverride All/' /etc/apache2/apache2.conf

USER lamp

CMD ["/run.sh"]