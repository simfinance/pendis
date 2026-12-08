import axios from "axios";

const BACKEND_URL = process.env.REACT_APP_BACKEND_URL;
export const API = `${BACKEND_URL}/api`;

export const http = axios.create({ baseURL: API, withCredentials: true });

export function formatApiErrorDetail(detail) {
  if (detail == null) return "Terjadi kesalahan. Silakan coba lagi.";
  if (typeof detail === "string") return detail;
  if (Array.isArray(detail))
    return detail.map((e) => (e && typeof e.msg === "string" ? e.msg : JSON.stringify(e))).filter(Boolean).join(" ");
  if (detail && typeof detail.msg === "string") return detail.msg;
  return String(detail);
}

/**
 * downloadExport — pulls a generated report (CSV/PDF) through the authenticated
 * session and hands it to the browser as a file download.
 *
 * Uses the same axios instance (withCredentials) so the http-only cookie session
 * applies; the server-generated filename is read from Content-Disposition when
 * the browser exposes it, otherwise we fall back to a sensible local name.
 * Throws with a readable message so the caller can toast it.
 */
export async function downloadExport(path, params = {}, fallbackName = "laporan") {
  const clean = {};
  Object.entries(params).forEach(([k, v]) => {
    if (v !== undefined && v !== null && v !== "") clean[k] = v;
  });
  let res;
  try {
    res = await http.get(path, { params: clean, responseType: "blob" });
  } catch (err) {
    // an error body arrives as a blob too — read it so the user sees the reason
    const blob = err?.response?.data;
    if (blob instanceof Blob) {
      try {
        const text = await blob.text();
        const parsed = JSON.parse(text);
        throw new Error(formatApiErrorDetail(parsed.detail));
      } catch (inner) {
        if (inner instanceof Error && inner.message && !(inner instanceof SyntaxError)) throw inner;
      }
    }
    throw new Error("Gagal mengunduh laporan. Silakan coba lagi.");
  }

  const disposition = res.headers?.["content-disposition"] || "";
  const match = /filename="?([^";]+)"?/i.exec(disposition);
  const name = match ? match[1] : fallbackName;

  const url = window.URL.createObjectURL(res.data);
  const a = document.createElement("a");
  a.href = url;
  a.download = name;
  document.body.appendChild(a);
  a.click();
  a.remove();
  window.URL.revokeObjectURL(url);
  return { filename: name, rows: res.headers?.["x-export-rows"] };
}
