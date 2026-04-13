@echo off
cd /d C:\Users\HP\Desktop\мдк_04_02_проект_09
vendor\bin\phpunit --log-junit results.xml
echo Тесты выполнены. Нажмите любую клавишу...
pause > nul