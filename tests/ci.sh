# Generated PHP package checks for v0.58.0
set -euo pipefail
find lib tests -name '*.php' -print0 | xargs -0 -n 1 php -l
composer validate --strict
composer config repositories.runtime '{"type":"path","url":"runtime","options":{"versions":{"browser-grpc/grpc-dc":"0.58.0"}}}'
composer install --no-interaction --no-progress --no-plugins --no-scripts
php tests/smoke.php
