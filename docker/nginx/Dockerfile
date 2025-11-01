FROM nginx:latest
RUN apt-get update && apt-get install -y
WORKDIR /var/www
RUN rm /etc/nginx/conf.d/default.conf
COPY ./certificates /etc/nginx/ssl
EXPOSE 80
ENTRYPOINT ["nginx"]
CMD ["-g", "daemon off;"]
