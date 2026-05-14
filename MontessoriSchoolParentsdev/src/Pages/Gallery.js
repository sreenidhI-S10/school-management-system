import React, { useEffect, useMemo, useState } from "react";
import {
  Box,
  Card,
  CardActions,
  CardMedia,
  Chip,
  CircularProgress,
  Collapse,
  Container,
  Divider,
  Fade,
  Grid,
  IconButton,
  InputBase,
  Paper,
  Tooltip,
  Typography,
} from "@mui/material";
import {
  CalendarToday,
  Description,
  Download,
  ExpandLess,
  ExpandMore,
  Person,
  PhotoCamera,
  Search,
} from "@mui/icons-material";
import apiEndpoints from "../apiconfig";

const Gallery = () => {
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState("");
  const [query, setQuery] = useState("");
  const [expanded, setExpanded] = useState({});
  const [items, setItems] = useState([]);

  useEffect(() => {
    const token = localStorage.getItem("parent_token");
    const rawStudent = localStorage.getItem("active_student");
    const studentGuid = rawStudent ? JSON.parse(rawStudent)?.guid : null;

    if (!token) {
      setError("Please login again (token missing).");
      setLoading(false);
      return;
    }

    if (!studentGuid) {
      setError("Please select a student to view photos & notes.");
      setLoading(false);
      return;
    }

    (async () => {
      try {
        const res = await fetch(
          `${apiEndpoints.activity}?student_guid=${studentGuid}`,
          {
            headers: { Authorization: `Bearer ${token}` },
          },
        );

        const data = await res.json();
        if (!data?.status) throw new Error(data?.message || "Failed to load");

        const normalized = (data.activities || []).map((a) => ({
          id: a.activity_guid || a.guid || a.id,
          title: a.title || "Activity",
          date: a.activity_date || a.date || "",
          teacher: a.teacher_name || a.teacher || "",
          notes: a.description || a.notes || "",
          photos: Array.isArray(a.images) ? a.images : a.photos || [],
        }));

        setItems(normalized);
      } catch (e) {
        setError(e?.message || "Something went wrong");
      } finally {
        setLoading(false);
      }
    })();
  }, []);

  const filtered = useMemo(() => {
    const q = query.trim().toLowerCase();
    if (!q) return items;
    return items.filter((x) => {
      const hay = `${x.title} ${x.teacher} ${x.notes}`.toLowerCase();
      return hay.includes(q);
    });
  }, [items, query]);

  return (
    <Box
      sx={{
        minHeight: "100vh",
        position: "relative",
        overflow: "hidden",
        backgroundImage: `
          linear-gradient(rgba(255, 255, 255, 0.92), rgba(255, 255, 255, 0.92)),
          url('https://images.unsplash.com/photo-1503676260728-1c00da094a0b?auto=format&fit=crop&w=1920')
        `,
        backgroundSize: "cover",
        backgroundPosition: "center",
        backgroundAttachment: "fixed",
        "&::before": {
          content: '""',
          position: "absolute",
          inset: 0,
          background: `
            radial-gradient(circle at 20% 80%, rgba(120, 119, 198, 0.1) 0%, transparent 50%),
            radial-gradient(circle at 80% 20%, rgba(255, 119, 198, 0.1) 0%, transparent 50%)
          `,
          pointerEvents: "none",
        },
      }}
    >
      {/* Decorative elements */}
      <Box
        sx={{
          position: "absolute",
          top: 100,
          right: 100,
          width: 200,
          height: 200,
          borderRadius: "50%",
          background:
            "radial-gradient(circle, rgba(120, 119, 198, 0.05) 0%, transparent 70%)",
          filter: "blur(40px)",
        }}
      />
      <Box
        sx={{
          position: "absolute",
          bottom: 100,
          left: 100,
          width: 150,
          height: 150,
          borderRadius: "50%",
          background:
            "radial-gradient(circle, rgba(255, 119, 198, 0.05) 0%, transparent 70%)",
          filter: "blur(30px)",
        }}
      />

      <Container
        maxWidth="xl"
        sx={{ position: "relative", zIndex: 1, px: { xs: 1.5, sm: 2, md: 3 } }}
      >
        <Fade in timeout={700}>
          <Box sx={{ py: { xs: 2.5, sm: 4 } }}>
            <Typography
              variant="h4"
              sx={{
                fontWeight: 700,
                color: "#333",
                mb: 1,
                fontSize: { xs: "1.75rem", md: "2.125rem" },
              }}
            >
              Photos & Notes
            </Typography>
            <Typography sx={{ color: "text.secondary" }}>
              View your child&apos;s activity photos and teacher notes in one
              place
            </Typography>
          </Box>
        </Fade>

        <Fade in timeout={800}>
          <Paper
            elevation={0}
            sx={{
              mb: 3,
              p: 2,
              borderRadius: "18px",
              background: "rgba(255, 255, 255, 0.7)",
              backdropFilter: "blur(20px)",
              border: "1px solid rgba(255, 255, 255, 0.3)",
              boxShadow: "0 8px 32px rgba(31, 38, 135, 0.1)",
            }}
          >
            <Box sx={{ position: "relative" }}>
              <Search
                sx={{
                  position: "absolute",
                  left: 14,
                  top: "50%",
                  transform: "translateY(-50%)",
                  color: "#666",
                }}
              />
              <InputBase
                value={query}
                onChange={(e) => setQuery(e.target.value)}
                placeholder="Search photos or notes..."
                sx={{
                  pl: 5,
                  pr: 2,
                  py: 1,
                  width: "100%",
                  height: 44,
                  borderRadius: "999px",
                  bgcolor: "rgba(255, 255, 255, 0.85)",
                  border: "1px solid rgba(0, 0, 0, 0.08)",
                  fontSize: "0.95rem",
                }}
              />
            </Box>
          </Paper>
        </Fade>

        {loading ? (
          <Paper
            elevation={0}
            sx={{
              p: 6,
              borderRadius: "18px",
              background: "rgba(255, 255, 255, 0.65)",
              textAlign: "center",
            }}
          >
            <CircularProgress />
            <Typography sx={{ mt: 2, color: "text.secondary" }}>
              Loading photos & notes...
            </Typography>
          </Paper>
        ) : error ? (
          <Paper
            elevation={0}
            sx={{
              p: 6,
              borderRadius: "18px",
              background: "rgba(255, 255, 255, 0.65)",
            }}
          >
            <Typography sx={{ fontWeight: 700, mb: 1 }}>
              Unable to load
            </Typography>
            <Typography sx={{ color: "text.secondary" }}>{error}</Typography>
          </Paper>
        ) : filtered.length === 0 ? (
          <Paper
            elevation={0}
            sx={{
              p: 6,
              borderRadius: "18px",
              background: "rgba(255, 255, 255, 0.65)",
              textAlign: "center",
            }}
          >
            <Typography sx={{ fontWeight: 700, mb: 1 }}>
              No items found
            </Typography>
            <Typography sx={{ color: "text.secondary" }}>
              Try changing the search term, or check if activities have photos /
              notes.
            </Typography>
          </Paper>
        ) : (
          <Grid container spacing={3} sx={{ pb: 4 }}>
            {filtered.map((x) => {
              const isOpen = Boolean(expanded[x.id]);
              return (
                <Grid
                  item
                  key={x.id || `${x.title}-${x.date}`}
                  sx={{ width: { xs: "100%", lg: "50%" } }}
                >
                  <Paper
                    elevation={0}
                    sx={{
                      borderRadius: "18px",
                      background: "rgba(255, 255, 255, 0.7)",
                      backdropFilter: "blur(20px)",
                      border: "1px solid rgba(255, 255, 255, 0.3)",
                      boxShadow: "0 8px 32px rgba(31, 38, 135, 0.1)",
                      overflow: "hidden",
                    }}
                  >
                    <Box
                      sx={{
                        p: 2.5,
                        display: "flex",
                        alignItems: "flex-start",
                        justifyContent: "space-between",
                        gap: 2,
                      }}
                    >
                      <Box sx={{ minWidth: 0 }}>
                        <Typography
                          sx={{
                            fontWeight: 800,
                            color: "#1a1a1a",
                            fontSize: "1.05rem",
                            mb: 0.5,
                            wordBreak: "break-word",
                          }}
                        >
                          {x.title}
                        </Typography>
                        <Box
                          sx={{
                            display: "flex",
                            alignItems: "center",
                            gap: 1.5,
                            flexWrap: "wrap",
                            color: "text.secondary",
                          }}
                        >
                          {x.date ? (
                            <Box
                              sx={{
                                display: "flex",
                                alignItems: "center",
                                gap: 0.7,
                              }}
                            >
                              <CalendarToday sx={{ fontSize: 16 }} />
                              <Typography variant="body2">{x.date}</Typography>
                            </Box>
                          ) : null}
                          {x.teacher ? (
                            <Box
                              sx={{
                                display: "flex",
                                alignItems: "center",
                                gap: 0.7,
                              }}
                            >
                              <Person sx={{ fontSize: 16 }} />
                              <Typography variant="body2">{x.teacher}</Typography>
                            </Box>
                          ) : null}
                        </Box>

                        <Box sx={{ mt: 1.5, display: "flex", gap: 1 }}>
                          <Chip
                            size="small"
                            icon={<PhotoCamera sx={{ fontSize: 16 }} />}
                            label={`${x.photos?.length || 0} Photos`}
                            sx={{ borderRadius: "999px" }}
                          />
                          <Chip
                            size="small"
                            icon={<Description sx={{ fontSize: 16 }} />}
                            label={x.notes ? "Notes" : "No Notes"}
                            sx={{ borderRadius: "999px" }}
                          />
                        </Box>
                      </Box>

                      <IconButton
                        onClick={() =>
                          setExpanded((prev) => ({
                            ...prev,
                            [x.id]: !prev[x.id],
                          }))
                        }
                        sx={{
                          bgcolor: "rgba(0,0,0,0.04)",
                          "&:hover": { bgcolor: "rgba(0,0,0,0.08)" },
                        }}
                      >
                        {isOpen ? <ExpandLess /> : <ExpandMore />}
                      </IconButton>
                    </Box>

                    <Box sx={{ px: 2.5, pb: 2.25 }}>
                      <Typography sx={{ fontWeight: 700, mb: 1 }}>
                        Teacher Notes
                      </Typography>
                      <Typography sx={{ color: "text.secondary" }}>
                        {x.notes || "No notes available for this activity."}
                      </Typography>
                    </Box>

                    <Collapse in={isOpen} timeout={250}>
                      <Divider />
                      <Box sx={{ p: 2.5, pt: 2 }}>
                        <Typography sx={{ fontWeight: 700, mb: 1 }}>
                          Photos
                        </Typography>

                        {x.photos?.length ? (
                          <Grid container spacing={2}>
                            {x.photos.map((photo, index) => (
                              <Grid
                                item
                                key={`${x.id || x.title}-photo-${index}`}
                                sx={{ width: { xs: "100%", sm: "50%" } }}
                              >
                                <Card
                                  sx={{
                                    borderRadius: "16px",
                                    overflow: "hidden",
                                    position: "relative",
                                    cursor: "pointer",
                                    transition: "all 0.25s ease",
                                    "&:hover": {
                                      transform: "scale(1.01)",
                                      boxShadow: "0 8px 24px rgba(0,0,0,0.12)",
                                    },
                                  }}
                                >
                                  <CardMedia
                                    component="img"
                                    height="200"
                                    image={photo}
                                    alt={`Activity photo ${index + 1}`}
                                    sx={{ objectFit: "cover" }}
                                  />
                                  <CardActions
                                    sx={{
                                      position: "absolute",
                                      bottom: 0,
                                      right: 0,
                                      p: 1,
                                    }}
                                  >
                                    <Tooltip title="Download">
                                      <IconButton
                                        component="a"
                                        href={photo}
                                        target="_blank"
                                        rel="noreferrer"
                                        size="small"
                                        sx={{
                                          bgcolor: "rgba(255,255,255,0.92)",
                                          "&:hover": {
                                            bgcolor: "rgba(255,255,255,1)",
                                          },
                                        }}
                                      >
                                        <Download fontSize="small" />
                                      </IconButton>
                                    </Tooltip>
                                  </CardActions>
                                </Card>
                              </Grid>
                            ))}
                          </Grid>
                        ) : (
                          <Typography sx={{ color: "text.secondary" }}>
                            No photos available for this activity.
                          </Typography>
                        )}
                      </Box>
                    </Collapse>
                  </Paper>
                </Grid>
              );
            })}
          </Grid>
        )}
      </Container>
    </Box>
  );
};

export default Gallery;
