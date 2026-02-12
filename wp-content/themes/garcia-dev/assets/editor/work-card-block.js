(function (wp) {
    if (!wp || !wp.blocks || !wp.element) return;

    wp.blocks.registerBlockType("garcia-dev/work-card", {
        title: "Work Card",
        category: "widgets",
        icon: "id",
        edit: function () {
            // Show a placeholder in editor
            return wp.element.createElement(
                "div",
                { className: "work-card-editor-placeholder" },
                "Work Card"
            );
        },
        save: function () {
            return null;
        },
    });
})(window.wp);
