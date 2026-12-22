
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Library Management</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="app">

    <aside class="sidebar">
        <a href="#dashboard" class="brand">
            <span class="brand-icon">B</span>
            BiblioTech
        </a>

        <p class="menu-label">MENU</p>

        <nav>
            <a href="#dashboard" class="nav-link active">
                <span>▦</span> Dashboard
            </a>
            <a href="#authors" class="nav-link">
                <span>♙</span> Authors
            </a>
            <a href="#books" class="nav-link">
                <span>▤</span> Books
            </a>
        </nav>

       
    </aside>

    <main class="main">

        <!-- <header class="topbar">
            <div>
                <p class="eyebrow">LIBRARY MANAGEMENT</p>
                <h1>Dashboard</h1>
                <p class="subtitle">Manage your authors and books.</p>
            </div>

           
        </header> -->

        <!-- <section id="dashboard" class="stats">

            <article class="stat-card">
                <div class="stat-icon blue">♙</div>
                <p>Total Authors</p>
                <h2>--</h2>
                <small>Registered authors</small>
            </article>

            <article class="stat-card">
                <div class="stat-icon purple">▤</div>
                <p>Total Books</p>
                <h2>--</h2>
                <small>Registered books</small>
            </article>

            <article class="stat-card">
                <div class="stat-icon green">▣</div>
                <p>Total Copies</p>
                <h2>--</h2>
                <small>Available and borrowed</small>
            </article>

        </section> -->


        <section id="authors" class="section">

            <div class="section-heading">
                <div>
                    <h2>Authors Management</h2>
                    <p>Add and manage library authors.</p>
                </div>
                <span class="count">Authors</span>
            </div>

            <div class="card">

                <h3>Add New Author</h3>

                <form  method="POST">

                    <div class="form-group">
                        <label for="author-name">Author Name</label>
                        <input type="hidden" name="action" value="add_author">
                        <input
                            type="text"
                            id="author-name"
                            name="name"
                            placeholder="Enter author name"
                        >
                    </div>

                    <button type="submit" name="submit" class="btn-primary">
                        + Add Author
                    </button>

                </form>

            </div>

            <div class="card table-card">

                <h3>Authors List</h3>

                <div class="table-wrapper">
                    <table>
                        <thead>
    <tr>
        <th>ID</th>
        <th>Author Name</th>
        <th>Actions</th>
    </tr>
</thead>

<tbody>
    <tr>
        <td>1</td>
        <td>Test Author</td>
        <td>
            <button
                type="button"
                class="btn-action btn-edit author-edit"
                data-id="1"
                data-name="Test Author">
                Edit
            </button>

            <button
                type="button"
                class="btn-action btn-delete author-delete"
                data-id="1"
                data-name="Test Author">
                Delete
            </button>
        </td>
    </tr>
</tbody>
                        
                    </table>
                </div>

            </div>




    <div id="editAuthorModal" class="modal" hidden>
        <div class="modal-content">
            <div class="modal-header">
                <h2>Edit Author</h2>
                <button type="button" id="closeEditModal">✕</button>
            </div>

            <p>Update author information.</p>

            <form method="POST" id="editAuthorForm">

                <input type="hidden" name="action" value="update_author">

                <input type="hidden" name="id" id="edit-author-id">

                <div class="form-group">
                    <label for="edit-author-name">Author Name</label>

                    <input
                        type="text"
                        id="edit-author-name"
                        name="name"
                        placeholder="Enter author name"
                        required
                    >
                </div>

                    <div class="modal-actions">

                    <button type="button" id="cancelEditModal">
                        Cancel
                    </button>

                    <button type="submit" class="btn-primary">
                        Save Changes
                    </button>

                    </div>

            </form>

    </div>
</div>

<div id="deleteAuthorModal" class="modal" hidden>

    <div class="modal-content">

        <div class="modal-header">
            <h2>Delete Author</h2>

            <button type="button" id="closeDeleteModal">
                ✕
            </button>
        </div>

        <p id="deleteAuthorMessage">
            Are you sure you want to delete this author?
        </p>

        <form method="POST">

            <input type="hidden" name="action" value="delete_author">

            <input type="hidden" name="id" id="delete-author-id">

            <div class="modal-actions">

                <button type="button" id="cancelDeleteModal">
                    Cancel
                </button>

                <button type="submit" class="btn-delete-confirm">
                    Yes, Delete
                </button>

            </div>

        </form>

    </div>

</div>

        </section>

        <!-- books -->

        <section id="books" class="section">

            <div class="section-heading">
                <div>
                    <h2>Books Management</h2>
                    <p>Add and manage library books.</p>
                </div>
                <span class="count">Books</span>
            </div>

            <div class="card">

                <h3>Add New Book</h3>

                <form method="POST">
                    <input type="hidden" name="action" value="add_book">
                    <div class="form-grid">

                        <div class="form-group">
                            <label for="isbn">ISBN</label>
                            <input
                                type="text"
                                id="isbn"
                                name="isbn"
                                placeholder="9780132350884"
                            >
                        </div>

                        <div class="form-group">
                            <label for="title">Book Title</label>
                            <input
                                type="text"
                                id="title"
                                name="title"
                                placeholder="Enter book title"
                            >
                        </div>

                        <div class="form-group">

                            <label for="author-id">Author</label>
                                    <select id="author-id" name="author_id" required>
                                    <option value="" selected disabled>Select an author</option>
                                   
                            </select>

                        </div>

                        <div class="form-group">
                            <label for="year">Publication Year</label>
                            <input
                                type="number"
                                id="year"
                                name="publication_year"
                                placeholder="2026"
                            >
                        </div>

                        <div class="form-group">
                            <label for="total">Total Copies</label>
                            <input
                                type="number"
                                id="total"
                                name="total_copies"
                                value="1"
                                min="1"
                            >
                        </div>

                        <div class="form-group">
                            <label for="available">Available Copies</label>
                            <input
                                type="number"
                                id="available"
                                name="available_copies"
                                value="1"
                                min="0"
                            >
                        </div>

                    </div>

                    <button type="submit" class="btn-primary">
                        + Add Book
                    </button>

                </form>

            </div>

            <div class="card table-card">

                <h3>Books List</h3>

                <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>ISBN</th>
                                <th>Title</th>
                                <th>Author</th>
                                <th>Year</th>
                                <th>Copies</th>
                                <th>Actions</th>
                            </tr>  
                        </thead>
                        <tbody>
                            <tr>
    <td>1</td>
    <td>9780132350884</td>
    <td>Clean Code</td>
    <td>Robert C. Martin</td>
    <td>2008</td>
    <td>5</td>

    <td class="actions">

        <button
            type="button"
            class="btn-action btn-edit book-edit"
            data-id="1"
            data-isbn="9780132350884"
            data-title="Clean Code"
            data-author-id="1"
            data-year="2008"
            data-total="5"
            data-available="3">
            Edit
        </button>

        <button
            type="button"
            class="btn-action btn-delete book-delete"
            data-id="1"
            data-title="Clean Code">
            Delete
        </button>

    </td>
</tr>
                            
                        </tbody>
                    </table>
                </div>

            </div>

            <!-- EDIT BOOK MODAL -->
<div id="editBookModal" class="modal" hidden>

    <div class="modal-content">

        <div class="modal-header">
            <h2>Edit Book</h2>
            <button type="button" id="closeEditBookModal">✕</button>
        </div>

        <p>Update book information.</p>

        <form method="POST">

            <input type="hidden" name="action" value="update_book">
            <input type="hidden" name="id" id="edit-book-id">

            <div class="form-group">
                <label for="edit-book-isbn">ISBN</label>
                <input type="text" id="edit-book-isbn" name="isbn" required>
            </div>

            <div class="form-group">
                <label for="edit-book-title">Book Title</label>
                <input type="text" id="edit-book-title" name="title" required>
            </div>

            <div class="form-group">
                <label for="edit-book-author">Author</label>

                <select id="edit-book-author" name="author_id" required>
                    <option value="1">Test Author</option>
                    <option value="2">Another Author</option>
                </select>
            </div>

            <div class="form-group">
                <label for="edit-book-year">Publication Year</label>
                <input type="number" id="edit-book-year" name="publication_year">
            </div>

            <div class="form-group">
                <label for="edit-book-total">Total Copies</label>
                <input type="number" id="edit-book-total" name="total_copies" min="1" required>
            </div>

            <div class="form-group">
                <label for="edit-book-available">Available Copies</label>
                <input type="number" id="edit-book-available" name="available_copies" min="0" required>
            </div>

            <div class="modal-actions">

                <button type="button" id="cancelEditBookModal">
                    Cancel
                </button>

                <button type="submit" class="btn-primary">
                    Save Changes
                </button>

            </div>

        </form>

    </div>
</div>

<!-- DELETE BOOK MODAL -->
<div id="deleteBookModal" class="modal" hidden>

    <div class="modal-content">

        <div class="modal-header">
            <h2>Delete Book</h2>

            <button type="button" id="closeDeleteBookModal">
                ✕
            </button>
        </div>

        <p id="deleteBookMessage">
            Are you sure you want to delete this book?
        </p>

        <form method="POST">

            <input type="hidden" name="action" value="delete_book">
            <input type="hidden" name="id" id="delete-book-id">

            <div class="modal-actions">

                <button type="button" id="cancelDeleteBookModal">
                    Cancel
                </button>

                <button type="submit" class="btn-delete-confirm">
                    Yes, Delete
                </button>

            </div>

        </form>

    </div>
</div>

        </section>

        <footer>
            BiblioTech · PHP PDO & MySQL Workshop
        </footer>

    </main>

</div>

<script>
    const modal = document.getElementById('editAuthorModal');

    const editButtons = document.querySelectorAll('.author-edit');

    const authorId = document.getElementById('edit-author-id');
    const authorName = document.getElementById('edit-author-name');

    const closeButton = document.getElementById('closeEditModal');
    const cancelButton = document.getElementById('cancelEditModal');

    editButtons.forEach(button => {
        button.addEventListener('click', () => {
            authorId.value = button.dataset.id;
            authorName.value = button.dataset.name;
            modal.hidden = false;
            authorName.focus();
        });

    });

    function closeModal() {
        modal.hidden = true;
    }

    closeButton.addEventListener('click', closeModal);
    cancelButton.addEventListener('click', closeModal);

    modal.addEventListener('click', (event) => {
        if (event.target === modal) {
            closeModal();
        }
    });



/// button DELETE -----
const deleteModal = document.getElementById('deleteAuthorModal');

const deleteButtons = document.querySelectorAll('.author-delete');

const deleteId = document.getElementById('delete-author-id');
const deleteMessage = document.getElementById('deleteAuthorMessage');

deleteButtons.forEach(button => {
    button.addEventListener('click', () => {
        deleteId.value = button.dataset.id;

        deleteMessage.textContent =
            `Are you sure you want to delete ${button.dataset.name}?`;

        deleteModal.hidden = false;
    });
});

function closeDeleteModal() {
    deleteModal.hidden = true;
}

document.getElementById('closeDeleteModal')
    .addEventListener('click', closeDeleteModal);

document.getElementById('cancelDeleteModal')
    .addEventListener('click', closeDeleteModal);

deleteModal.addEventListener('click', event => {
    if (event.target === deleteModal) {
        closeDeleteModal();
    }
});


// Edit Book
const editBookModal = document.getElementById('editBookModal');
const editBookButtons = document.querySelectorAll('.book-edit');

const editBookId = document.getElementById('edit-book-id');
const editBookIsbn = document.getElementById('edit-book-isbn');
const editBookTitle = document.getElementById('edit-book-title');
const editBookAuthor = document.getElementById('edit-book-author');
const editBookYear = document.getElementById('edit-book-year');
const editBookTotal = document.getElementById('edit-book-total');
const editBookAvailable = document.getElementById('edit-book-available');

editBookButtons.forEach(button => {
    button.addEventListener('click', () => {
        editBookId.value = button.dataset.id;
        editBookIsbn.value = button.dataset.isbn;
        editBookTitle.value = button.dataset.title;
        editBookAuthor.value = button.dataset.authorId;
        editBookYear.value = button.dataset.year;
        editBookTotal.value = button.dataset.total;
        editBookAvailable.value = button.dataset.available;

        editBookModal.hidden = false;
        editBookTitle.focus();
    });
});

function closeEditBookModal() {
    editBookModal.hidden = true;
}

document.getElementById('closeEditBookModal')
    .addEventListener('click', closeEditBookModal);

document.getElementById('cancelEditBookModal')
    .addEventListener('click', closeEditBookModal);

editBookModal.addEventListener('click', event => {
    if (event.target === editBookModal) {
        closeEditBookModal();
    }
});


// delete book
const deleteBookModal = document.getElementById('deleteBookModal');
const deleteBookButtons = document.querySelectorAll('.book-delete');

const deleteBookId = document.getElementById('delete-book-id');
const deleteBookMessage = document.getElementById('deleteBookMessage');

deleteBookButtons.forEach(button => {
    button.addEventListener('click', () => {
        deleteBookId.value = button.dataset.id;

        deleteBookMessage.textContent =
            `Are you sure you want to delete "${button.dataset.title}"?`;

        deleteBookModal.hidden = false;
    });
});

function closeDeleteBookModal() {
    deleteBookModal.hidden = true;
}

document.getElementById('closeDeleteBookModal')
    .addEventListener('click', closeDeleteBookModal);

document.getElementById('cancelDeleteBookModal')
    .addEventListener('click', closeDeleteBookModal);

deleteBookModal.addEventListener('click', event => {
    if (event.target === deleteBookModal) {
        closeDeleteBookModal();
    }
});


</script>

</body>
</html>
