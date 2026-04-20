const express = require("express");
const cors = require("cors");
const posts = require("./data/posts");

const app = express();
const PORT = process.env.PORT || 5000;

app.use(cors());
app.use(express.json());

app.get("/", (req, res) => {
  res.send("Backend server is running");
});

app.get("/posts", (req, res) => {
  try {
    const page = parseInt(req.query.page, 10) || 1;
    const limit = parseInt(req.query.limit, 10) || 5;
    const search = (req.query.search || "").toLowerCase();

    let results = posts;

    if (search) {
      results = posts.filter((post) => {
        return (
          post.title.toLowerCase().includes(search) ||
          post.content.toLowerCase().includes(search)
        );
      });
    }

    const total = results.length;
    const totalPages = Math.ceil(total / limit);
    const startIndex = (page - 1) * limit;
    const endIndex = startIndex + limit;
    const paginatedPosts = results.slice(startIndex, endIndex);

    res.status(200).json({
      total,
      page,
      limit,
      totalPages,
      posts: paginatedPosts
    });
  } catch (error) {
    res.status(500).json({
      message: "Something went wrong on the server.",
      error: error.message
    });
  }
});

app.listen(PORT, () => {
  console.log(`Server is running on http://localhost:${PORT}`);
});