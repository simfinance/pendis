#!/bin/bash
# Reset BL-04 demo state: 0 mappings, 3 open mismatches (1 CRITICAL, 1 WARNING, 1 INFO)
cd /app/backend
python3 -c "
from pymongo import MongoClient; import os
from dotenv import load_dotenv; load_dotenv('/app/backend/.env')
c=MongoClient(os.environ['MONGO_URL']); db=c[os.environ['DB_NAME']]
print('cleared mappings=%d resolutions=%d' % (db.data_mappings.delete_many({}).deleted_count, db.mapping_resolutions.delete_many({}).deleted_count))
"
curl -s -c /tmp/reset.cookie -X POST http://localhost:8001/api/auth/login -H 'Content-Type: application/json' \
  -d '{"email":"arieftrisula@gmail.com","password":"Warlog#Admin2026"}' -o /dev/null
curl -s -b /tmp/reset.cookie -X POST http://localhost:8001/api/integrations/inalogpal/sync -o /dev/null
curl -s -b /tmp/reset.cookie http://localhost:8001/api/sku/mismatches | python3 -c "import sys,json;d=json.load(sys.stdin);print('open:',d['open_count'],d['by_severity'])"
