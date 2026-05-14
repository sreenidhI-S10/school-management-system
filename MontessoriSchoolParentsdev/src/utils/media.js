import apiEndpoints from "../apiconfig";

const getApiOrigin = () => {
  try {
    return new URL(apiEndpoints.register).origin;
  } catch {
    return window.location.origin;
  }
};

const getApiBaseDir = () => {
  try {
    // e.g. https://example.com/api/register.php -> https://example.com/api/
    return new URL(".", apiEndpoints.register).toString();
  } catch {
    return `${window.location.origin}/`;
  }
};

const normalizeMediaValue = (value) => {
  if (!value || typeof value !== "string") return "";
  const trimmed = value.trim();
  if (!trimmed) return "";

  const normalized = trimmed.replace(/\\/g, "/");

  // If the DB accidentally stores an absolute filesystem path, extract the uploads segment.
  // Example: C:/xampp/htdocs/app/uploads/avatar.jpg -> uploads/avatar.jpg
  const lower = normalized.toLowerCase();
  const uploadsIdx = lower.lastIndexOf("/uploads/");
  return uploadsIdx >= 0 ? normalized.slice(uploadsIdx + 1) : normalized;
};

const resolveAgainstBase = (candidate, base) => {
  if (!candidate) return "";
  if (candidate.startsWith("data:")) return candidate;
  if (candidate.startsWith("http://") || candidate.startsWith("https://")) return candidate;
  if (candidate.startsWith("//")) return `${window.location.protocol}${candidate}`;

  try {
    return new URL(candidate, base).toString();
  } catch {
    return "";
  }
};

// Preferred resolver: relative media is usually stored next to the PHP endpoints (common: /api/uploads/...).
export const resolveMediaUrl = (value) => {
  const candidate = normalizeMediaValue(value);
  const origin = getApiOrigin();
  const apiBaseDir = getApiBaseDir();

  if (!candidate) return "";
  if (candidate.startsWith("/")) return resolveAgainstBase(candidate, `${origin}/`);
  return resolveAgainstBase(candidate, apiBaseDir);
};

// Fallback resolver: treat relative paths as root-relative on the domain (common: /uploads/...).
export const resolveMediaUrlFromOrigin = (value) => {
  const candidate = normalizeMediaValue(value);
  const origin = getApiOrigin();

  if (!candidate) return "";
  if (candidate.startsWith("/")) return resolveAgainstBase(candidate, `${origin}/`);
  return resolveAgainstBase(candidate, `${origin}/`);
};

export const withCacheBust = (url, cacheKey) => {
  if (!url) return "";
  if (!cacheKey) return url;
  try {
    const u = new URL(url);
    u.searchParams.set("v", String(cacheKey));
    return u.toString();
  } catch {
    return url;
  }
};
