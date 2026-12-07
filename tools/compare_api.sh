#!/usr/bin/env bash
# Compara la API original (PHP) con la API Laravel usando los mismos inputs.
set -u
O=http://localhost:8080
L=http://localhost:8000/api
CO=/tmp/c_o.txt
CL=/tmp/c_l.txt
rm -f $CO $CL

req() { # method path data
  local m=$1 p=$2 d=${3:-}
  local ro rl lp
  lp=$(echo "$p" | sed 's/\.php//')
  ro=$(curl -s -b $CO -c $CO -X "$m" -H 'Content-Type: application/json' ${d:+-d "$d"} -w '\n%{http_code}' "$O$p")
  rl=$(curl -s -b $CL -c $CL -X "$m" -H 'Content-Type: application/json' ${d:+-d "$d"} -w '\n%{http_code}' "$L$lp")
  local bo bl
  bo=$(echo "$ro" | head -n -1 | python3 -c 'import sys,json;d=sys.stdin.read();
try: print(json.dumps(json.loads(d),sort_keys=True,ensure_ascii=False))
except Exception: print(d.strip())')
  bl=$(echo "$rl" | head -n -1 | python3 -c 'import sys,json;d=sys.stdin.read();
try: print(json.dumps(json.loads(d),sort_keys=True,ensure_ascii=False))
except Exception: print(d.strip())')
  local co cl
  co=$(echo "$ro" | tail -n1); cl=$(echo "$rl" | tail -n1)
  if [ "$bo" == "$bl" ] && [ "$co" == "$cl" ]; then
    echo "OK   $m $p -> $co"
  else
    echo "DIFF $m $p"
    echo "  orig($co): $bo"
    echo "  larv($cl): $bl"
  fi
}

echo "--- sin sesion ---"
req GET /participantes.php
req GET /premios.php
req POST /registrar.php '{"nombre":"X","apellido":"Y","numero_rifa":1}'
req GET /eliminar.php '?id=1'
req POST /actualizar.php '{"id":1,"nombre":"A","apellido":"B","numero_rifa":2}'
req POST /login.php '{"usuario":"bad","password":"x"}'
req GET /login.php

echo "--- login ---"
req POST /login.php '{"usuario":"userupla","password":"upla123"}'

echo "--- con sesion ---"
req GET /participantes.php
req GET /premios.php
req POST /registrar.php '{"nombre":"  Ana ","apellido":"Perez","numero_rifa":"77"}'
req POST /registrar.php '{"nombre":"","apellido":"Perez","numero_rifa":5}'
req POST /registrar.php '{"nombre":"Ana","apellido":"Perez"}'
req POST /actualizar.php '{"id":2,"nombre":"Santiago","apellido":"Ulpin","numero_rifa":99}'
req POST /actualizar.php '{"id":999,"nombre":"a","apellido":"b","numero_rifa":1}'
req POST /actualizar.php '{"id":"x","nombre":"a","apellido":"b","numero_rifa":1}'
req GET '/eliminar.php?id=abc'
req GET '/eliminar.php?id=1'
req GET '/eliminar.php?id=1'
req GET /participantes.php
req POST /participantes.php
req POST /premios.php
req GET /registrar.php
req GET /logout.php
req GET /participantes.php
