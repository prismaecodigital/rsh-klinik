import React from 'react';
import DashboardLayout from '@/Layouts/DashboardLayout';
import Breadcrumb from '@/Components/Breadcrumb/Breadcrumb';
import FaqForm from './Partials/FaqForm';

function FaqCreate({ faqCategories }) {
  return (
    <>
      <Breadcrumb title="Create FAQ" pageName="Create" prevPage={[{ text: 'FAQs', link: route('cms.faqs.index') }]} />

      <div className="content-box max-w-3xl">
        <FaqForm mode="create" faq={null} categories={faqCategories} />
      </div>
    </>
  );
}

FaqCreate.layout = (page) => <DashboardLayout title="Create FAQ" children={page} />;

export default FaqCreate;

