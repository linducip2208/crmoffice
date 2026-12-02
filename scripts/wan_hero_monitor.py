import requests, time, sys, os, glob

PROMPT_ID = "fada2a3a-ed85-484c-b763-735f8868b764"
OUT_DIR = r"D:\project laravel\crmoffice\public\marketing\landing"
os.makedirs(OUT_DIR, exist_ok=True)

for i in range(60):
    time.sleep(60)
    try:
        h = requests.get(f"http://127.0.0.1:8188/history/{PROMPT_ID}", timeout=15).json()
    except Exception as e:
        print(f"[{i}] history fetch fail: {e}", flush=True)
        continue
    if PROMPT_ID not in h:
        print(f"[{i}] not in history yet (queued/running)", flush=True)
        continue
    entry = h[PROMPT_ID]
    if entry.get("status", {}).get("status_str") == "error":
        print("JOB ERROR: " + str(entry.get("status"))[:2000], flush=True)
        sys.exit(1)
    # find mp4 outputs
    outs = []
    for node_id, node_out in (entry.get("outputs") or {}).items():
        for f in node_out.get("gifs", []):
            outs.append((f.get("subfolder", ""), f.get("filename", "")))
    if not outs:
        print(f"[{i}] in history but no video yet", flush=True)
        continue
    print("VIDEO DONE: " + str(outs), flush=True)
    import cv2
    for sub, fn in outs:
        src = os.path.join(r"D:\ComfyUI\output", sub, fn)
        cap = cv2.VideoCapture(src)
        ok, frame = cap.read()
        if ok:
            dst = os.path.join(OUT_DIR, "hero-dashboard.png")
            cv2.imwrite(dst, frame)
            print("FRAME SAVED: " + dst, flush=True)
        else:
            print("FRAME READ FAIL: " + src, flush=True)
        cap.release()
    sys.exit(0)

print("TIMEOUT after 60 min", flush=True)
sys.exit(2)
