(() => {
    function getSelectedValues(select) {
        return [...select.selectedOptions].map(option => option.value);
    }

    function updateExclusiveOptions(target, sourceSelectedValues) {
        const selectedValues = new Set(sourceSelectedValues);
        for (const option of target.options) {
            if (option.value === "") {
                continue;
            }

            const disabled = selectedValues.has(option.value);
            option.disabled = disabled;
            option.hidden = disabled;
            if (disabled) {
                option.selected = false;
            }
        }
    }

    function syncExclusiveOptions(source) {
        const targetId = source.dataset.exclusiveTarget;
        if (!targetId) {
            return;
        }

        const target = document.getElementById(targetId);
        if (!target) {
            return;
        }

        updateExclusiveOptions(target, getSelectedValues(source));
    }

    document.addEventListener("DOMContentLoaded", () => {
        const selects = document.querySelectorAll(
            "select[data-exclusive-target]"
        );

        selects.forEach(select => {
            select.addEventListener("change", () => {
                syncExclusiveOptions(select);
            });

            syncExclusiveOptions(select);
        });
        }
    );

})();