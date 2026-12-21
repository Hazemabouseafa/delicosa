FROM wordpress:cli AS cli
FROM wordpress:php8.3-apache
COPY --from=cli /usr/local/bin/wp /usr/local/bin/wp
COPY theme/ /opt/delicosa/
COPY deploy/check.php deploy/setup.php /opt/
COPY deploy/start.sh /usr/local/bin/apache2-delicosa
RUN chmod 755 /usr/local/bin/apache2-delicosa && wp --allow-root --info
CMD ["apache2-delicosa"]
