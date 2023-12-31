@echo off
REM Set the path to your MySQL binaries folder
set MYSQL_PATH="C:\wamp64\bin\mysql\mysql8.0.31\bin"

REM Set the path to your backup destination
set BACKUP_PATH="C:\backup"

REM Set the current date as a variable (to use in the backup filename)
set CURRENT_DATE=%DATE:~-4%_%DATE:~3,2%_%DATE:~0,2%

REM Use the mysqldump command to export the database
%MYSQL_PATH%\mysqldump -u root -p pos > %BACKUP_PATH%\database_backup_%CURRENT_DATE%.sql
