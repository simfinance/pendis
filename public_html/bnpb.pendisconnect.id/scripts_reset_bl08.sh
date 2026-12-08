#!/bin/bash
# Reset BL-08 demo state: clears the mismatch lifecycle (mismatch_state) on top of
# the BL-04 baseline (0 mappings, 3 detected mismatches = 1 CRITICAL / 1 WARNING / 1 INFO),
# so every mismatch is back to status OPEN with a fresh detection timestamp.
cd /app/backend
python3 -c "
from pymongo import MongoClient; import os
from dotenv import load_dotenv; load_dotenv('/app/backend/.env')
c=MongoClient(os.environ['MONGO_URL']); db=c[os.environ['DB_NAME']]
print('cleared mappings=%d resolutions=%d lifecycle=%d' % (
    db.data_mappings.delete_many({}).deleted_count,
    db.mapping_resolutions.delete_many({}).deleted_count,
    db.mismatch_state.delete_many({}).deleted_count))
"
curl -s -c /tmp/reset_bl08.cookie -X POST http://localhost:8001/api/auth/login -H 'Content-Type: application/json' \
  -d '{"email":"arieftrisula@gmail.com","password":"Warlog#Admin2026"}' -o /dev/null
curl -s -b /tmp/reset_bl08.cookie -X POST http://localhost:8001/api/integrations/inalogpal/sync -o /dev/null
curl -s -b /tmp/reset_bl08.cookie http://localhost:8001/api/mismatches | python3 -c "import sys,json;d=json.load(sys.stdin);print('total:',d['total'],'by_status:',d['summary']['by_status'],'by_severity:',d['summary']['by_severity'])"
