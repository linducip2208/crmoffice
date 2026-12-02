import requests, time, sys, os

JOBS = {
    "fc18b085-ca34-4004-a602-0402bcf9294c": "portal",
    "4c6d0b0a-e5af-43cd-ad04-da120b0ff3f1": "workflow",
    "743ada56-7708-43cd-afcb-be27719c0417": "features-grid",
    "35dd4fee-4a63-4069-a759-533fdcbb53b3": "testimonial",
    "c93152c4-9ea9-4ad8-9ab5-259943854566": "pricing",
    "e51f1671-0c08-4db1-bbc3-296516e32577": "cta",
}
OUT_DIR = r"D:\project laravel\crmoffice\public\marketing\landing"
COMFY_OUT = r"D:\ComfyUI\output"
os.makedirs(OUT_DIR, exist_ok=True)
done = set()

import cv2

for i in range(120):
    time.sleep(60)
    for pid, name in JOBS.items():
        if pid in done:
            continue
        try:
            h = requests.get(f"http://127.0.0.1:8188/history/{pid}", timeout=15).json()
        except Exception as e:
            print(f"[{i}] {name}: fetch fail {e}", flush=True)
            continue
        if pid not in h:
            continue
        entry = h[pid]
        if entry.get("status", {}).get("status_str") == "error":
            print(f"{name} JOB ERROR", flush=True)
            done.add(pid)
            continue
        outs = []
        for node_out in (entry.get("outputs") or {}).values():
            for f in node_out.get("gifs", []):
                outs.append((f.get("subfolder", ""), f.get("filename", "")))
        if not outs:
            continue
        for sub, fn in outs:
            src = os.path.join(COMFY_OUT, sub, fn)
            cap = cv2.VideoCapture(src)
            ok, frame = cap.read()
            if ok:
                dst = os.path.join(OUT_DIR, name + ".png")
                cv2.imwrite(dst, frame)
                print(f"SAVED {dst} from {fn}", flush=True)
            else:
                print(f"READ FAIL {src}", flush=True)
            cap.release()
        done.add(pid)
    print(f"[{i}] done={len(done)}/6", flush=True)
    if len(done) == 6:
        sys.exit(0)

print("TIMEOUT", flush=True)
sys.exit(2)
