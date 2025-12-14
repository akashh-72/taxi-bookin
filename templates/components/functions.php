<?php
/**
 * Reusable Card Component
 */

function renderCard($title, $content, $options = []) {
    $class = $options['class'] ?? '';
    $icon = $options['icon'] ?? '';
    $badge = $options['badge'] ?? '';
    $badgeClass = $options['badge_class'] ?? 'primary';
    $footer = $options['footer'] ?? '';
    
    $html = '<div class="card ' . htmlspecialchars($class) . '">';
    
    // Card Header
    if ($title || $badge) {
        $html .= '<div class="card-header">';
        if ($icon) {
            $html .= '<i class="' . htmlspecialchars($icon) . '"></i> ';
        }
        $html .= '<h3>' . htmlspecialchars($title) . '</h3>';
        if ($badge) {
            $html .= '<span class="card-badge ' . htmlspecialchars($badgeClass) . '">' . htmlspecialchars($badge) . '</span>';
        }
        $html .= '</div>';
    }
    
    // Card Content
    $html .= '<div class="card-content">';
    if (is_callable($content)) {
        $html .= $content();
    } else {
        $html .= $content;
    }
    $html .= '</div>';
    
    // Card Footer
    if ($footer) {
        $html .= '<div class="card-footer">';
        if (is_callable($footer)) {
            $html .= $footer();
        } else {
            $html .= $footer;
        }
        $html .= '</div>';
    }
    
    $html .= '</div>';
    
    return $html;
}

/**
 * Reusable Table Component
 */

function renderTable($headers, $data, $options = []) {
    $class = $options['class'] ?? '';
    $sortable = $options['sortable'] ?? false;
    $pagination = $options['pagination'] ?? [];
    $actions = $options['actions'] ?? [];
    $emptyMessage = $options['empty_message'] ?? 'No data available';
    
    if (empty($data)) {
        return '<div class="table-empty">' . htmlspecialchars($emptyMessage) . '</div>';
    }
    
    $html = '<div class="table-container">';
    
    if (!empty($options['title'])) {
        $html .= '<div class="table-header">';
        $html .= '<h4>' . htmlspecialchars($options['title']) . '</h4>';
        if (!empty($options['actions'])) {
            $html .= '<div class="table-actions">' . $options['actions'] . '</div>';
        }
        $html .= '</div>';
    }
    
    $html .= '<table class="table ' . htmlspecialchars($class) . '">';
    
    // Table Headers
    $html .= '<thead><tr>';
    foreach ($headers as $header) {
        $sortClass = $sortable ? 'sortable' : '';
        $html .= '<th class="' . $sortClass . '"';
        if (isset($header['width'])) {
            $html .= ' style="width: ' . htmlspecialchars($header['width']) . '"';
        }
        $html .= '>';
        $html .= htmlspecialchars($header['title']);
        if ($sortable && isset($header['sortable']) && $header['sortable']) {
            $html .= ' <i class="fas fa-sort"></i>';
        }
        $html .= '</th>';
    }
    if (!empty($actions)) {
        $html .= '<th>Actions</th>';
    }
    $html .= '</tr></thead>';
    
    // Table Body
    $html .= '<tbody>';
    foreach ($data as $row) {
        $html .= '<tr>';
        foreach ($headers as $header) {
            $key = $header['key'];
            $value = $row[$key] ?? '';
            
            $html .= '<td';
            if (isset($header['class'])) {
                $html .= ' class="' . htmlspecialchars($header['class']) . '"';
            }
            $html .= '>';
            
            // Handle custom rendering
            if (isset($header['render']) && is_callable($header['render'])) {
                $html .= $header['render']($value, $row);
            } else {
                $html .= htmlspecialchars($value);
            }
            
            $html .= '</td>';
        }
        
        // Action buttons
        if (!empty($actions)) {
            $html .= '<td class="actions-cell">';
            foreach ($actions as $action) {
                $icon = $action['icon'] ?? '';
                $class = $action['class'] ?? 'btn btn-sm';
                $title = $action['title'] ?? '';
                $onclick = $action['onclick'] ?? '';
                
                $html .= '<button type="button" class="' . htmlspecialchars($class) . '"';
                if ($title) $html .= ' title="' . htmlspecialchars($title) . '"';
                if ($onclick) $html .= ' onclick="' . htmlspecialchars($onclick) . '"';
                $html .= '>';
                if ($icon) $html .= '<i class="' . htmlspecialchars($icon) . '"></i>';
                $html .= '</button> ';
            }
            $html .= '</td>';
        }
        
        $html .= '</tr>';
    }
    $html .= '</tbody></table>';
    
    // Pagination
    if (!empty($pagination)) {
        $html .= '<div class="table-pagination">';
        $current = $pagination['current'] ?? 1;
        $total = $pagination['total'] ?? 1;
        $baseUrl = $pagination['url'] ?? '';
        
        if ($current > 1) {
            $prevUrl = $baseUrl . '?page=' . ($current - 1);
            $html .= '<a href="' . htmlspecialchars($prevUrl) . '" class="pagination-btn">Previous</a>';
        }
        
        $start = max(1, $current - 2);
        $end = min($total, $current + 2);
        
        for ($i = $start; $i <= $end; $i++) {
            if ($i == $current) {
                $html .= '<span class="pagination-current">' . $i . '</span>';
            } else {
                $html .= '<a href="' . htmlspecialchars($baseUrl . '?page=' . $i) . '" class="pagination-link">' . $i . '</a>';
            }
        }
        
        if ($current < $total) {
            $nextUrl = $baseUrl . '?page=' . ($current + 1);
            $html .= '<a href="' . htmlspecialchars($nextUrl) . '" class="pagination-btn">Next</a>';
        }
        
        $html .= '</div>';
    }
    
    $html .= '</div>';
    
    return $html;
}

/**
 * Reusable Modal Component
 */

function renderModal($id, $title, $content, $footer = '', $options = []) {
    $size = $options['size'] ?? 'medium'; // small, medium, large
    $sizeClass = $size === 'small' ? 'modal-sm' : ($size === 'large' ? 'modal-lg' : '');
    
    $html = '<div id="' . htmlspecialchars($id) . '" class="modal-overlay" style="display: none;">';
    $html .= '<div class="modal-container ' . $sizeClass . '">';
    $html .= '<div class="modal-header">';
    $html .= '<h3>' . htmlspecialchars($title) . '</h3>';
    $html .= '<button type="button" class="modal-close" onclick="closeModal(\'' . htmlspecialchars($id) . '\')">&times;</button>';
    $html .= '</div>';
    
    $html .= '<div class="modal-body">';
    if (is_callable($content)) {
        $html .= $content();
    } else {
        $html .= $content;
    }
    $html .= '</div>';
    
    if ($footer) {
        $html .= '<div class="modal-footer">';
        if (is_callable($footer)) {
            $html .= $footer();
        } else {
            $html .= $footer;
        }
        $html .= '</div>';
    }
    
    $html .= '</div></div>';
    
    return $html;
}

/**
 * Reusable Status Badge Component
 */

function renderStatusBadge($status, $options = []) {
    $type = $options['type'] ?? 'default';
    $size = $options['size'] ?? 'medium'; // small, medium, large
    
    $class = 'status-badge status-' . htmlspecialchars($type) . ' size-' . htmlspecialchars($size);
    
    return '<span class="' . $class . '">' . htmlspecialchars($status) . '</span>';
}

/**
 * Reusable Alert Component
 */

function renderAlert($message, $type = 'info', $options = []) {
    $dismissible = $options['dismissible'] ?? true;
    $icon = $options['icon'] ?? '';
    
    $class = 'alert alert-' . htmlspecialchars($type);
    if ($dismissible) {
        $class .= ' alert-dismissible';
    }
    
    $html = '<div class="' . $class . '">';
    if ($icon) {
        $html .= '<i class="' . htmlspecialchars($icon) . '"></i> ';
    }
    $html .= htmlspecialchars($message);
    
    if ($dismissible) {
        $html .= '<button type="button" class="alert-close" onclick="this.parentElement.remove()">&times;</button>';
    }
    
    $html .= '</div>';
    
    return $html;
}

/**
 * Reusable Search Form Component
 */

function renderSearchForm($action, $fields = [], $options = []) {
    $method = $options['method'] ?? 'GET';
    $class = $options['class'] ?? 'search-form';
    $submitText = $options['submit_text'] ?? 'Search';
    $submitIcon = $options['submit_icon'] ?? 'fas fa-search';
    $clearUrl = $options['clear_url'] ?? '';
    
    $html = '<form method="' . htmlspecialchars($method) . '" action="' . htmlspecialchars($action) . '" class="' . htmlspecialchars($class) . '">';
    
    foreach ($fields as $field) {
        $html .= '<div class="form-group">';
        
        if (!empty($field['label'])) {
            $html .= '<label class="form-label">' . htmlspecialchars($field['label']) . '</label>';
        }
        
        $fieldType = $field['type'] ?? 'text';
        $fieldClass = 'form-control';
        if (isset($field['class'])) {
            $fieldClass .= ' ' . $field['class'];
        }
        
        $html .= '<input type="' . htmlspecialchars($fieldType) . '" ';
        $html .= 'name="' . htmlspecialchars($field['name']) . '" ';
        $html .= 'class="' . htmlspecialchars($fieldClass) . '"';
        
        if (isset($field['placeholder'])) {
            $html .= ' placeholder="' . htmlspecialchars($field['placeholder']) . '"';
        }
        if (isset($field['value'])) {
            $html .= ' value="' . htmlspecialchars($field['value']) . '"';
        }
        if (isset($field['required']) && $field['required']) {
            $html .= ' required';
        }
        
        $html .= '>';
        $html .= '</div>';
    }
    
    $html .= '<div class="form-group">';
    $html .= '<label class="form-label"> </label>';
    $html .= '<button type="submit" class="btn btn-primary">';
    if ($submitIcon) {
        $html .= '<i class="' . htmlspecialchars($submitIcon) . '"></i> ';
    }
    $html .= htmlspecialchars($submitText);
    $html .= '</button>';
    $html .= '</div>';
    
    if ($clearUrl) {
        $html .= '<div class="form-group">';
        $html .= '<label class="form-label"> </label>';
        $html .= '<a href="' . htmlspecialchars($clearUrl) . '" class="btn btn-secondary">';
        $html .= '<i class="fas fa-times"></i> Clear';
        $html .= '</a>';
        $html .= '</div>';
    }
    
    $html .= '</form>';
    
    return $html;
}