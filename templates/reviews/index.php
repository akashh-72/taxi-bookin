<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1><i class="fas fa-star"></i> Reviews</h1>
        <a href="<?= url('/reviews/create') ?>" class="btn btn-primary">
            <i class="fas fa-plus"></i> Create Review
        </a>
    </div>
    
    <div class="card">
        <div class="card-header">
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">All Reviews</h5>
                <input type="text" class="form-control" placeholder="Search reviews..." style="max-width: 300px;" data-search="#reviews-table">
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped" id="reviews-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Ride</th>
                            <th>Reviewer</th>
                            <th>Reviewed</th>
                            <th>Rating</th>
                            <th>Comment</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($reviews as $review): ?>
                        <tr>
                            <td><?= e($review['id']) ?></td>
                            <td>#<?= e($review['ride_id']) ?></td>
                            <td><?= e($review['reviewer_name']) ?></td>
                            <td><?= e($review['reviewed_name']) ?></td>
                            <td>
                                <div class="text-warning">
                                    <?php for ($i = 1; $i <= 5; $i++): ?>
                                        <?php if ($i <= $review['rating']): ?>
                                            <i class="fas fa-star"></i>
                                        <?php else: ?>
                                            <i class="far fa-star"></i>
                                        <?php endif; ?>
                                    <?php endfor; ?>
                                    (<?= e($review['rating']) ?>/5)
                                </div>
                            </td>
                            <td><?= e(substr($review['comment'], 0, 50)) ?>...</td>
                            <td><?= e(date('M j, Y', strtotime($review['created_at']))) ?></td>
                            <td>
                                <a href="<?= url('/reviews/' . $review['id']) ?>" class="btn btn-sm btn-primary">
                                    <i class="fas fa-eye"></i> View
                                </a>
                                <a href="<?= url('/reviews/' . $review['id'] . '/edit') ?>" class="btn btn-sm btn-warning">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                                <form method="POST" action="<?= url('/reviews/' . $review['id'] . '/delete') ?>" style="display: inline;">
                                    <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
                                    <button type="submit" class="btn btn-sm btn-danger" data-confirm="Are you sure you want to delete this review?">
                                        <i class="fas fa-trash"></i> Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>