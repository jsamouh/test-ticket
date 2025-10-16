# Prerequis

- Linux Env
- Docker

# Setup
- cd myprojectfromgithub/
- docker build .

# Launch
- cd myprojectfromgithub/
- docker run -ti -e LISTING_NUMBER=31 -e KEEP_ONLY_COUNT=2,4,8 -v "$PWD":/usr/src/myapp {DOCKER_IMAGE_ID}
