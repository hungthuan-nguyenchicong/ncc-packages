# Thay 'wordpress-container-name' bằng tên container wordpress của bạn

> docker exec -it wordpress-container-name wp media regenerate --yes --allow-root

wp-app-test

> docker exec -it wp-app-test wp media regenerate --yes --allow-root

docker run -it --rm \
 --volumes-from wp-app-test \
 --network $(docker inspect wp-app-test -f '{{range .NetworkSettings.Networks}}{{.NetworkID}}{{end}}') \
 wordpress:cli wp media regenerate --yes --allow-root

# 1. Chui vào container bằng root

docker exec -it -u root wp-app-test sh

# 2. Tải WP-CLI về (trong container)

curl -O https://raw.githubusercontent.com/wp-cli/builds/gh-pages/phar/wp-cli.phar

# 3. Cấp quyền và di chuyển vào hệ thống

chmod +x wp-cli.phar
mv wp-cli.phar /usr/local/bin/wp

# 4. Kiểm tra xem đã có chưa

wp --info --allow-root

RUN curl -O https://raw.githubusercontent.com/wp-cli/builds/gh-pages/phar/wp-cli.phar \
 && chmod +x wp-cli.phar \
 && mv wp-cli.phar /usr/local/bin/wp

docker-compose restart
