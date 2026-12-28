import React from 'react';
import FrontendLayout from '@/Layouts/FrontendLayout';
import InfoPageContent from '@/Components/InfoPageContent';

export default function PpidShow({ page, pages, section, sectionLabel }) {
    return (
        <FrontendLayout title={page.title}>
            <InfoPageContent page={page} pages={pages} section={section} sectionLabel={sectionLabel} />
        </FrontendLayout>
    );
}
