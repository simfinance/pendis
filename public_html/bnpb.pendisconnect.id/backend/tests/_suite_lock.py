"""Cross-module mutex for the suites that mutate the SHARED SKU-mapping state.

`pytest.ini` pins `-n 2 --dist loadscope`, which hands each *module* to an
arbitrary worker. `test_phase3d.py` (BL-04) and `test_bl08.py` (BL-08) both wipe
and rebuild the SAME collections (`data_mappings`, `mapping_resolutions`,
`mismatch_state` and the InaLOGPAL mirror), so without a guard they can run
CONCURRENTLY and destroy each other's fixtures.

This is a TEST-ONLY serialisation guard — no product behaviour depends on it.
"""
import errno
import os
import time
from contextlib import contextmanager

LOCK_PATH = "/tmp/warlog_sku_suite.lock"
STALE_AFTER = 900          # reclaim a lock left behind by a crashed worker


@contextmanager
def sku_suite_lock(timeout=900, poll=0.25):
    fd = None
    deadline = time.time() + timeout
    while True:
        try:
            fd = os.open(LOCK_PATH, os.O_CREAT | os.O_EXCL | os.O_WRONLY)
            break
        except OSError as exc:
            if exc.errno != errno.EEXIST:
                raise
            try:
                if time.time() - os.path.getmtime(LOCK_PATH) > STALE_AFTER:
                    os.unlink(LOCK_PATH)
                    continue
            except OSError:
                continue                      # vanished between checks → retry
            if time.time() > deadline:
                raise TimeoutError(f"timed out waiting for {LOCK_PATH}")
            time.sleep(poll)
    try:
        os.write(fd, str(os.getpid()).encode())
        yield
    finally:
        os.close(fd)
        try:
            os.unlink(LOCK_PATH)
        except OSError:
            pass
