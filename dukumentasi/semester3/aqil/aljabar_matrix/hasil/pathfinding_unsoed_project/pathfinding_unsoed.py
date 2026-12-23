#!/usr/bin/env python3
"""
Implementasi Aljabar Linear Berbasis Matriks (Algoritma Floyd-Warshall)
untuk Penentuan Rute Terpendek Berbasis Jaringan Jalan OpenStreetMap.

Studi Kasus:
Fakultas Teknik Unsoed (Blater, Purbalingga) -> Kampus Utama Unsoed (Grendeng, Purwokerto)
Atribusi Data Peta: © OpenStreetMap contributors (ODbL)
"""

import argparse
import csv
import json
import math
import time
from datetime import datetime, timezone
from pathlib import Path
from typing import Dict, List, Tuple

import matplotlib.pyplot as plt
import networkx as nx
import numpy as np
import osmnx as ox


# Koordinat akses gerbang jalan kendaraan (lat, lon)
DEFAULT_ORIGIN = (-7.42878, 109.33678)       # Akses Gerbang FT Unsoed, Jl. Mayjen Sungkono, Blater
DEFAULT_DESTINATION = (-7.40385, 109.24775)  # Akses Gerbang Kampus Utama Unsoed, Jl. HR Boenyamin, Grendeng


def parse_coords(coord_str: str) -> Tuple[float, float]:
    parts = [p.strip() for p in coord_str.split(",")]
    if len(parts) != 2:
        raise ValueError(f"Format koordinat tidak valid: '{coord_str}'. Gunakan 'lat,lon'.")
    return float(parts[0]), float(parts[1])


def haversine_meters(lat1: float, lon1: float, lat2: float, lon2: float) -> float:
    r = 6371000.0
    phi1, phi2 = math.radians(lat1), math.radians(lat2)
    dphi = math.radians(lat2 - lat1)
    dlambda = math.radians(lon2 - lon1)
    a = math.sin(dphi / 2.0) ** 2 + math.cos(phi1) * math.cos(phi2) * math.sin(dlambda / 2.0) ** 2
    return 2.0 * r * math.atan2(math.sqrt(a), math.sqrt(1.0 - a))


def format_osm_tag(val) -> str:
    if val is None:
        return "-"
    if isinstance(val, list):
        return " / ".join(str(v) for v in val)
    return str(val)


def build_simple_digraph(G_multi: nx.MultiDiGraph) -> nx.DiGraph:
    """Konversi MultiDiGraph OSMnx menjadi DiGraph berarah dengan bobot ruas minimum (meter)."""
    G_dir = nx.DiGraph()
    for node_id, data in G_multi.nodes(data=True):
        G_dir.add_node(node_id, x=float(data["x"]), y=float(data["y"]))

    for u, v, data in G_multi.edges(data=True):
        if u == v:
            continue
        length = float(data.get("length", np.inf))
        if not np.isfinite(length) or length <= 0:
            continue
        name = format_osm_tag(data.get("name"))
        highway = format_osm_tag(data.get("highway"))
        oneway = bool(data.get("oneway", False))

        if G_dir.has_edge(u, v):
            if length < G_dir[u][v]["length"]:
                G_dir[u][v].update(length=length, name=name, highway=highway, oneway=oneway)
        else:
            G_dir.add_edge(u, v, length=length, name=name, highway=highway, oneway=oneway)

    return G_dir


def floyd_warshall_min_plus(W: np.ndarray) -> Tuple[np.ndarray, np.ndarray]:
    """
    Algoritma Floyd-Warshall menggunakan operasi aljabar matriks min-plus:
    D^(k)[i, j] = min(D^(k-1)[i, j], D^(k-1)[i, k] + D^(k-1)[k, j])
    Kompleksitas Waktu: O(V^3), Kompleksitas Ruang: O(V^2).
    """
    n = W.shape[0]
    dist = W.copy()
    next_node = np.full((n, n), -1, dtype=np.int32)

    has_edge = np.isfinite(W) & (W > 0)
    rows, cols = np.where(has_edge)
    next_node[rows, cols] = cols.astype(np.int32)
    np.fill_diagonal(next_node, np.arange(n, dtype=np.int32))

    for k in range(n):
        through_k = dist[:, k : k + 1] + dist[k : k + 1, :]
        improved = through_k < dist
        dist = np.where(improved, through_k, dist)
        next_k = np.broadcast_to(next_node[:, k : k + 1], (n, n))
        next_node = np.where(improved, next_k, next_node)

    return dist, next_node


def reconstruct_path(next_node: np.ndarray, u: int, v: int) -> List[int]:
    if next_node[u, v] == -1:
        return []
    path = [u]
    curr = u
    visited = {u}
    while curr != v:
        curr = int(next_node[curr, v])
        if curr == -1 or curr in visited:
            return []
        visited.add(curr)
        path.append(curr)
    return path


def main() -> None:
    parser = argparse.ArgumentParser(
        description="Penentuan Rute Terpendek FT Unsoed -> Kampus Utama Unsoed (Floyd-Warshall + OSM)"
    )
    parser.add_argument(
        "--origin-coords",
        type=str,
        default=f"{DEFAULT_ORIGIN[0]},{DEFAULT_ORIGIN[1]}",
        help="Koordinat asal 'lat,lon' (default: gerbang FT Unsoed Blater)",
    )
    parser.add_argument(
        "--destination-coords",
        type=str,
        default=f"{DEFAULT_DESTINATION[0]},{DEFAULT_DESTINATION[1]}",
        help="Koordinat tujuan 'lat,lon' (default: gerbang Kampus Utama Unsoed Grendeng)",
    )
    parser.add_argument(
        "--buffer-degrees",
        type=float,
        default=0.015,
        help="Margin bounding box dalam derajat koordinat (default: 0.015)",
    )
    parser.add_argument(
        "--max-nodes",
        type=int,
        default=1200,
        help="Batas peringatan ukuran matriks V x V untuk Floyd-Warshall (default: 1200)",
    )
    parser.add_argument(
        "--output-dir",
        type=str,
        default="hasil_rute",
        help="Folder keluaran artefak hasil (default: hasil_rute)",
    )
    args = parser.parse_args()

    orig_lat, orig_lon = parse_coords(args.origin_coords)
    dest_lat, dest_lon = parse_coords(args.destination_coords)
    out_dir = Path(args.output_dir)
    out_dir.mkdir(parents=True, exist_ok=True)

    west = min(orig_lon, dest_lon) - args.buffer_degrees
    east = max(orig_lon, dest_lon) + args.buffer_degrees
    south = min(orig_lat, dest_lat) - args.buffer_degrees
    north = max(orig_lat, dest_lat) + args.buffer_degrees

    print("=== 1. MENGUNDUH JARINGAN JALAN OPENSTREETMAP ===")
    print(f"Titik Asal   : ({orig_lat:.6f}, {orig_lon:.6f})")
    print(f"Titik Tujuan : ({dest_lat:.6f}, {dest_lon:.6f})")
    print(f"Bounding Box : W={west:.5f}, S={south:.5f}, E={east:.5f}, N={north:.5f}")

    download_utc = datetime.now(timezone.utc).isoformat()
    G_raw = ox.graph_from_bbox(
        bbox=(west, south, east, north),
        network_type="drive",
        simplify=True,
    )

    orig_node = int(ox.nearest_nodes(G_raw, X=orig_lon, Y=orig_lat))
    dest_node = int(ox.nearest_nodes(G_raw, X=dest_lon, Y=dest_lat))

    snap_orig_m = haversine_meters(
        orig_lat, orig_lon, G_raw.nodes[orig_node]["y"], G_raw.nodes[orig_node]["x"]
    )
    snap_dest_m = haversine_meters(
        dest_lat, dest_lon, G_raw.nodes[dest_node]["y"], G_raw.nodes[dest_node]["x"]
    )

    print(f"Node Asal (OSM ID {orig_node})   | Jarak snap: {snap_orig_m:.2f} m")
    print(f"Node Tujuan (OSM ID {dest_node}) | Jarak snap: {snap_dest_m:.2f} m")
    if snap_orig_m > 300.0 or snap_dest_m > 300.0:
        print("[PERINGATAN] Jarak snap > 300 m! Periksa kembali koordinat gerbang kendaraan.")

    print("\n=== 2. MENYUSUN GRAF BERARAH & SUBGRAF KORIDOR VALID ===")
    G_full = build_simple_digraph(G_raw)
    if not nx.has_path(G_full, orig_node, dest_node):
        raise RuntimeError(
            "Tidak ditemukan jalur berarah dari titik asal ke tujuan. Perbesar --buffer-degrees."
        )

    reachable_from_orig = nx.descendants(G_full, orig_node) | {orig_node}
    can_reach_dest = nx.ancestors(G_full, dest_node) | {dest_node}
    corridor_nodes = sorted(reachable_from_orig & can_reach_dest)
    G_sub = G_full.subgraph(corridor_nodes).copy()

    n_nodes = G_sub.number_of_nodes()
    n_edges = G_sub.number_of_edges()
    print(f"Graf Koridor Terfilter: {n_nodes} node, {n_edges} edge berarah")

    if n_nodes > args.max_nodes:
        print(
            f"[INFO] Jumlah node ({n_nodes}) melebihi --max-nodes ({args.max_nodes}). "
            "Komputasi tetap dilanjutkan dengan NumPy vectorized min-plus."
        )

    node_list = list(G_sub.nodes())
    node_to_idx: Dict[int, int] = {nid: idx for idx, nid in enumerate(node_list)}

    W = np.full((n_nodes, n_nodes), np.inf, dtype=np.float64)
    np.fill_diagonal(W, 0.0)
    for u, v, data in G_sub.edges(data=True):
        i, j = node_to_idx[u], node_to_idx[v]
        W[i, j] = float(data["length"])

    print("\n=== 3. MENJALANKAN FLOYD-WARSHALL (MIN-PLUS MATRIX) ===")
    t0 = time.perf_counter()
    dist_matrix, next_node_matrix = floyd_warshall_min_plus(W)
    elapsed_sec = time.perf_counter() - t0

    orig_idx = node_to_idx[orig_node]
    dest_idx = node_to_idx[dest_node]
    shortest_m = float(dist_matrix[orig_idx, dest_idx])

    if not np.isfinite(shortest_m):
        raise RuntimeError("Jarak terpendek bernilai INF; graf tidak terhubung.")

    path_indices = reconstruct_path(next_node_matrix, orig_idx, dest_idx)
    path_osm_ids = [node_list[idx] for idx in path_indices]

    segments = []
    cum_dist = 0.0
    for step in range(len(path_osm_ids) - 1):
        u_id = path_osm_ids[step]
        v_id = path_osm_ids[step + 1]
        edata = G_sub[u_id][v_id]
        seg_len = float(edata["length"])
        cum_dist += seg_len
        segments.append(
            {
                "urutan": step + 1,
                "node_asal": u_id,
                "node_tujuan": v_id,
                "nama_jalan": edata["name"],
                "tipe_jalan": edata["highway"],
                "satu_arah": edata["oneway"],
                "panjang_m": round(seg_len, 3),
                "kumulatif_m": round(cum_dist, 3),
            }
        )

    assert abs(cum_dist - shortest_m) < 1e-5, "Ketidakcocokan antara matriks jarak dan jumlah segmen!"

    print(f"Waktu Komputasi Floyd-Warshall : {elapsed_sec:.4f} detik")
    print(f"Total Jarak Terpendek (OSM)    : {shortest_m:.2f} meter ({shortest_m / 1000.0:.3f} km)")
    print(f"Jumlah Simpang pada Rute       : {len(path_osm_ids)} node ({len(segments)} segmen)")

    print("\n=== 4. MENYIMPAN ARTEFAK HASIL ===")
    with open(out_dir / "nodes_osm.csv", "w", newline="", encoding="utf-8") as f:
        writer = csv.writer(f)
        writer.writerow(["indeks_matriks", "osm_node_id", "latitude", "longitude"])
        for idx, nid in enumerate(node_list):
            writer.writerow([idx, nid, G_sub.nodes[nid]["y"], G_sub.nodes[nid]["x"]])

    with open(out_dir / "edges_osm.csv", "w", newline="", encoding="utf-8") as f:
        writer = csv.writer(f)
        writer.writerow(["node_asal", "node_tujuan", "panjang_m", "nama_jalan", "tipe_jalan", "satu_arah"])
        for u, v, data in G_sub.edges(data=True):
            writer.writerow([u, v, round(data["length"], 3), data["name"], data["highway"], data["oneway"]])

    with open(out_dir / "matriks_jarak_terpendek_m.csv", "w", newline="", encoding="utf-8") as f:
        writer = csv.writer(f)
        writer.writerow(["node_id"] + [str(nid) for nid in node_list])
        for i, nid in enumerate(node_list):
            row_vals = [
                "INF" if not np.isfinite(val) else f"{val:.2f}" for val in dist_matrix[i]
            ]
            writer.writerow([nid] + row_vals)

    with open(out_dir / "segmen_rute_terpilih.csv", "w", newline="", encoding="utf-8") as f:
        fieldnames = [
            "urutan",
            "node_asal",
            "node_tujuan",
            "nama_jalan",
            "tipe_jalan",
            "satu_arah",
            "panjang_m",
            "kumulatif_m",
        ]
        writer = csv.DictWriter(f, fieldnames=fieldnames)
        writer.writeheader()
        writer.writerows(segments)

    summary_payload = {
        "judul_studi_kasus": "Penentuan Rute Terpendek FT Unsoed ke Kampus Utama Unsoed (Floyd-Warshall)",
        "sumber_data_jaringan": "OpenStreetMap via OSMnx",
        "atribusi": "© OpenStreetMap contributors (ODbL)",
        "waktu_unduh_utc": download_utc,
        "versi_osmnx": ox.__version__,
        "versi_numpy": np.__version__,
        "titik_asal": {
            "koordinat_input": [orig_lat, orig_lon],
            "osm_node_id": orig_node,
            "koordinat_node_snap": [G_sub.nodes[orig_node]["y"], G_sub.nodes[orig_node]["x"]],
            "jarak_snap_m": round(snap_orig_m, 2),
        },
        "titik_tujuan": {
            "koordinat_input": [dest_lat, dest_lon],
            "osm_node_id": dest_node,
            "koordinat_node_snap": [G_sub.nodes[dest_node]["y"], G_sub.nodes[dest_node]["x"]],
            "jarak_snap_m": round(snap_dest_m, 2),
        },
        "statistik_graf": {
            "jumlah_node_V": n_nodes,
            "jumlah_edge_E": n_edges,
            "ukuran_matriks": f"{n_nodes} x {n_nodes}",
        },
        "hasil_floyd_warshall": {
            "jarak_terpendek_m": round(shortest_m, 2),
            "jarak_terpendek_km": round(shortest_m / 1000.0, 3),
            "jumlah_segmen_rute": len(segments),
            "waktu_eksekusi_detik": round(elapsed_sec, 4),
            "rute_osm_node_ids": path_osm_ids,
        },
    }
    with open(out_dir / "hasil_rute.json", "w", encoding="utf-8") as f:
        json.dump(summary_payload, f, indent=2, ensure_ascii=False)

    fig, ax = plt.subplots(figsize=(11, 7), dpi=200)
    for u, v in G_raw.edges():
        x_vals = [G_raw.nodes[u]["x"], G_raw.nodes[v]["x"]]
        y_vals = [G_raw.nodes[u]["y"], G_raw.nodes[v]["y"]]
        ax.plot(x_vals, y_vals, color="#CBD5E1", linewidth=0.6, alpha=0.7, zorder=1)

    for u, v in G_sub.edges():
        x_vals = [G_sub.nodes[u]["x"], G_sub.nodes[v]["x"]]
        y_vals = [G_sub.nodes[u]["y"], G_sub.nodes[v]["y"]]
        ax.plot(x_vals, y_vals, color="#64748B", linewidth=0.9, alpha=0.75, zorder=2)

    route_lons = [G_sub.nodes[nid]["x"] for nid in path_osm_ids]
    route_lats = [G_sub.nodes[nid]["y"] for nid in path_osm_ids]
    ax.plot(
        route_lons,
        route_lats,
        color="#DC2626",
        linewidth=3.0,
        label=f"Rute Terpendek Floyd–Warshall ({shortest_m / 1000.0:.2f} km)",
        zorder=4,
    )

    ax.scatter(
        [route_lons[0]], [route_lats[0]], color="#16A34A", s=90, zorder=5, label="Asal: FT Unsoed (Blater)"
    )
    ax.scatter(
        [route_lons[-1]], [route_lats[-1]], color="#1D4ED8", s=90, zorder=5, label="Tujuan: Kampus Utama Unsoed"
    )

    ax.set_title(
        "Rute Terpendek Berbasis Matriks Floyd–Warshall (Jaringan Jalan OpenStreetMap)\n"
        "Fakultas Teknik Unsoed (Blater) → Kampus Utama Unsoed (Grendeng)",
        fontsize=11,
        fontweight="bold",
        pad=12,
    )
    ax.set_xlabel("Longitude (°E)")
    ax.set_ylabel("Latitude (°N)")
    ax.legend(loc="upper right", frameon=True, fontsize=9)
    ax.grid(True, linestyle="--", linewidth=0.4, alpha=0.5)
    fig.text(
        0.99,
        0.01,
        "Data Jaringan Jalan: © OpenStreetMap contributors (ODbL) | Komputasi: Floyd–Warshall Min-Plus",
        ha="right",
        fontsize=7.5,
        color="#475569",
    )
    plt.tight_layout()
    plt.savefig(out_dir / "rute_terpendek_osm.png")
    plt.close(fig)

    print(f"Semua artefak berhasil disimpan di folder: {out_dir.resolve()}")


if __name__ == "__main__":
    main()
