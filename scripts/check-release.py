"""Apply the established XvX credential guard to the exact release history."""

import hashlib
import importlib.util
import os
from pathlib import Path
import subprocess
import sys


GUARD_SHA256 = "0af01aff7b6023e74e3c534a33d402c101fedb6334a8ada83e5e71dafc1f43d5"
POLICY_SHA256 = "53a3b824d76fca4937d15d6b5e2e5b07495c2bf18834d97fe57ea037642483dc"


def main():
    path = Path(os.environ["XVX_PUSH_GUARD"]).resolve(strict=True)
    policy = path.parents[2] / "deploy/credential-guard/check_config.py"
    for source, expected in ((path, GUARD_SHA256), (policy, POLICY_SHA256)):
        if hashlib.sha256(source.read_bytes()).hexdigest() != expected:
            raise RuntimeError("Established credential guard changed; review required")
    spec = importlib.util.spec_from_file_location("xpa_release_guard", path)
    guard = importlib.util.module_from_spec(spec)
    spec.loader.exec_module(guard)
    repo = Path(__file__).resolve().parents[1]
    release = subprocess.check_output(["git", "rev-parse", "HEAD"], cwd=repo, text=True).strip()
    commits = subprocess.check_output(["git", "rev-list", release], cwd=repo, text=True).splitlines()
    scanner = guard._scanner()
    guard._check_configurations(repo, commits)
    guard._scan(repo, release, scanner)
    print(f"Credential configuration and pinned full-history scan passed: {release}")


if __name__ == "__main__":
    try:
        main()
    except Exception as error:
        print(f"Release blocked: {getattr(error, 'code', type(error).__name__)}", file=sys.stderr)
        sys.exit(1)
